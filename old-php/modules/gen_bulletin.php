<?php
require_once('../tcpdf/tcpdf.php'); // Inclure la bibliothèque TCPDF
require_once('../bd.php'); // Inclure la connexion à la base de données

// Initialisation des variables
$classeId = isset($_GET['classe_id']) ? $_GET['classe_id'] : '';  // Vérifie si classe_id est dans l'URL
$queryClassesNam = "SELECT LibelleClasse FROM classes WHERE IdClasse='$classeId' LIMIT 1";
$resultClassesNam = $db->query($queryClassesNam);
$resultClassesN = $resultClassesNam->fetch(PDO::FETCH_ASSOC);
$classeNam = $resultClassesN['LibelleClasse'] ?? '';  // Assurez-vous que la variable soit initialisée

// Récupérer toutes les classes si classe_id est vide
$queryClasses = "SELECT IdClasse, LibelleClasse FROM classes ORDER BY LibelleClasse";
$resultClasses = $db->query($queryClasses);


// Récupérer l'année scolaire actuelle
$idY = $_SESSION['currentY_ID_SETTINGS'];

// Créer une instance de TCPDF
$pdf = new TCPDF();

// Définir le titre du document
$pdf->SetFont('helvetica', 'B', 16);

// Si une classe est spécifiée dans l'URL, générer seulement pour cette classe
if (!empty($classeId)) {
    // Code original pour générer les bulletins pour une classe spécifique (inchangé)
    generateBulletinsForClass($classeId, $db, $pdf, $idY);
} else {
    // Si classe_id est vide, générer pour toutes les classes
    foreach ($resultClasses as $class) {
        $classeId = $class['IdClasse'];
        $classeNam = $class['LibelleClasse'];  // Définir correctement $classeNam pour chaque classe
        
        // Ajouter une page pour spécifier la classe
        $pdf->AddPage();
        $pdf->SetFont('helvetica', 'B', 20);
        $pdf->Cell(0, 10, "Bulletins de Notes - Classe: " . htmlspecialchars($classeNam), 0, 1, 'C');
        $pdf->Ln(10);  // Espacement avant de commencer les bulletins

        // Générer les bulletins pour cette classe
        generateBulletinsForClass($classeId, $db, $pdf, $idY, $classeNam); // Passer $classeNam à la fonction
    }
}

$pdf->Output('bulletin.pdf', 'I'); // Télécharger le PDF

// Fonction pour générer les bulletins pour une classe
function generateBulletinsForClass($classeId, $db, $pdf, $idY, $classeNam = '') {
    // Réinitialisation des variables pour chaque classe
    $notes = [];
    $typesEvaluation = [];
    $primaryStudents = []; // Pour stocker les apprenants du primaire
    $secondaryStudents = [];

    // Récupérer les types d'évaluation associés à la classe
    $queryNiveau = "SELECT IdNiveau FROM classes WHERE IdClasse = :classeId";
    $stmt = $db->prepare($queryNiveau);
    $stmt->bindParam(':classeId', $classeId, PDO::PARAM_INT);
    $stmt->execute();
    $niveau = $stmt->fetch(PDO::FETCH_ASSOC);
    $idNiveau = $niveau['IdNiveau'] ?? null;

    if ($idNiveau) {
        // 2. Récupérer les types d'évaluation associés au cycle de ce niveau
        $queryTypesEvaluation = "
            SELECT t.id_type_evaluation, t.libelle_type_evaluation
            FROM type_evaluation t
            JOIN niveaux n ON t.cycles LIKE CONCAT('%', n.idcycle, '%')
            WHERE n.IdNiveau = :idNiveau
        ";
        $stmtTypes = $db->prepare($queryTypesEvaluation);
        $stmtTypes->bindParam(':idNiveau', $idNiveau, PDO::PARAM_INT);
        $stmtTypes->execute();
        $typesEvaluation = $stmtTypes->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Récupérer les inscriptions pour cette classe
    $queryInscriptions = "
        SELECT i.IdInscription, a.NomApprenant, a.PrenomApprenant
        FROM inscription i
        JOIN apprenants a ON i.IdApprenant = a.IdApprenant
        WHERE i.IdClasse = :classeId AND i.AnneeScolaire = '$idY'
    ";
    $stmtInscriptions = $db->prepare($queryInscriptions);
    $stmtInscriptions->bindParam(':classeId', $classeId, PDO::PARAM_INT);
    $stmtInscriptions->execute();
    $inscriptions = $stmtInscriptions->fetchAll(PDO::FETCH_ASSOC);

    // 4. Récupérer les notes des apprenants
    foreach ($inscriptions as $inscription) {
        $queryNotes = "
            SELECT n.id_note, n.id_type_evaluation, n.note, n.date_note, n.idtempdetail, l.id_lecon, c.libellecours as libelle
            FROM notes n
            JOIN lecon l ON n.id_lecon = l.id_lecon
            JOIN cours c ON l.idcours = c.idcours
            WHERE n.id_inscription = :inscriptionId
        ";
        $stmtNotes = $db->prepare($queryNotes);
        $stmtNotes->bindParam(':inscriptionId', $inscription['IdInscription'], PDO::PARAM_INT);
        $stmtNotes->execute();
        $notes[$inscription['IdInscription']] = $stmtNotes->fetchAll(PDO::FETCH_ASSOC);

        // Vérification de l'appartenance au primaire (idtempdetail = 0)
        foreach ($notes[$inscription['IdInscription']] as $note) {
            if ($note['idtempdetail'] == 0) {
                $primaryStudents[] = $inscription;
                break; // Un apprenant ne peut être qu'une seule fois dans cette catégorie
            }elseif($note['idtempdetail'] == 1 || $note['idtempdetail'] == 2){
                $secondaryStudents[] = $inscription;  
                break;              
            }
        }
    }









    if($primaryStudents){
    // Générer les bulletins pour les apprenants du primaire de cette classe
    foreach ($primaryStudents as $inscription) {
        // Ajouter une nouvelle page pour chaque apprenant
        $pdf->AddPage();

        
        $infos = $db->query("SELECT * FROM infos LIMIT 1");
        $info = $infos->fetchAll(PDO::FETCH_ASSOC);
        $infoNom=$info[0]['nom'];
        $infoInd=$info[0]['indicatif'];
        $infotel1=$info[0]['tel1'];
        $infotel2=$info[0]['tel2'];
        $infoAuth=$info[0]['nameggla'];
        $infotelggla=$info[0]['telggla'];
        $infoemail=$info[0]['email'];
        $infoadresse=$info[0]['adresse'];
        $infonum_auto=$info[0]['num_auto'];
        $infodevise=$info[0]['devise'];
        $infologo=$info[0]['logo'];        
        

        $pdf->Cell(0, 1, "Ecole $infoNom", 0, 1, 'C');        
        $pdf->Cell(0, 1, "DEVISE : $infodevise", 0, 1, 'C'); 
        $pdf->Cell(0, 1, "Sise à $infoadresse", 0, 1, 'C');
        $pdf->Ln(15);  
        $pdf->Image("../assets/img/$infologo", 90, 30, 30);  // 10, 10 : position, 30 : largeur (ajuster)  
        $pdf->Ln(15);
        $pdf->Cell(0, 1, "Autorisation : $infonum_auto", 0, 1, 'C');           
        $pdf->Cell(0, 1, "Tel : $infoInd  $infotel1 / $infotel2", 0, 1, 'C');    
        $pdf->Cell(0, 1, "Email : $infoemail", 0, 1, 'C');                               
        $pdf->Cell(0, 1, "_________________________________________________________________________", 0, 1, 'C');  
        $pdf->Cell(0, 1, "Bulletin de Notes ", 0, 1, 'C');              
         
        // Insérer le logo de l'école (remplacer par le chemin du logo réel)

        $pdf->Ln(10);  // Espacement après le logo

        // Informations de l'apprenant avec taille de texte agrandie
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->SetTextColor(255, 255, 255);  // Texte blanc pour les titres
        $pdf->SetFillColor(76, 175, 80);  // Couleur de fond verte claire pour les titres
        $pdf->Cell(0, 10, "Nom: " . htmlspecialchars($inscription['NomApprenant']) . " " . htmlspecialchars($inscription['PrenomApprenant']), 0, 1, 'L', 1);
        $pdf->Cell(0, 10, "Classe: " . htmlspecialchars($classeNam), 0, 1, 'L', 1);
        $pdf->Ln(5);  // Espacement

        // Créer le tableau avec les notes
        $pdf->SetFont('helvetica', '', 10);

        $html = '<table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%;">';
        $html .= '<thead>';
        $html .= '<tr style="background-color: #F1F8E9; color: #333;">';  // Fond très clair pour le tableau
        $html .= '<th style="text-align: center; padding: 8px;">Leçon / Evaluation</th>';
        foreach ($typesEvaluation as $typeEval) {
            $html .= '<th style="text-align: center; padding: 8px; background-color: #4CAF50; color: white; font-size:15rem">' . htmlspecialchars($typeEval['libelle_type_evaluation']) . '</th>';
        }
        $html .= '<th style="text-align: center; padding: 8px; background-color: #4CAF50; color: black; font-size:15rem">Moyenne</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';

        // Moyenne générale de l'apprenant
        $totalMoyenneGenerale = 0;
        $totalLeconCount = 0;

        $lessons = [];
        foreach ($notes[$inscription['IdInscription']] as $note) {
            $lessons[$note['id_lecon']] = $note['libelle'];
        }

        // Affichage des leçons et calcul des moyennes
        foreach ($lessons as $lessonId => $lessonName) {
            $html .= '<tr>';
            $html .= '<td style="padding: 8px; font-weight: bold; font-size:15rem; color:#4CAF50">' . htmlspecialchars($lessonName) . '</td>';

            $sum = 0;
            $count = 0;
            $allNotesAvailable = true;

            foreach ($typesEvaluation as $typeEval) {
                // Filtrer les notes par leçon et type d'évaluation
                $notesForLessonAndEval = array_filter($notes[$inscription['IdInscription']], function($note) use ($lessonId, $typeEval) {
                    return $note['id_lecon'] == $lessonId && $note['id_type_evaluation'] == $typeEval['id_type_evaluation'];
                });

                if (count($notesForLessonAndEval) > 0) {
                    $evalSum = 0;
                    $evalCount = 0;
                    foreach ($notesForLessonAndEval as $note) {
                        $evalSum += $note['note'];
                        $evalCount++;
                    }
                    $html .= '<td style="text-align: center; color:#4CAF50; padding: 8px; font-size:15rem">' . number_format($evalSum / $evalCount, 2) . '</td>';
                    $sum += $evalSum;
                    $count += $evalCount;
                } else {
                    $html .= '<td style="text-align: center; color:#4CAF50; padding: 8px; font-size:15rem">Aucune note</td>';
                    $allNotesAvailable = false;
                }
            }

            // Calcul de la moyenne de la leçon
            $averageForLesson = ($count > 0) ? number_format($sum / $count, 2) : 'Aucune note';
            $html .= '<td style="text-align: center; color:#4CAF50 ; padding: 8px; font-weight: bold; font-size:15rem">' . $averageForLesson . '</td>';

            // Ajouter à la moyenne générale
            if ($allNotesAvailable && $count > 0) {
                $totalMoyenneGenerale += $sum / $count;
                $totalLeconCount++;
            }
            $html .= '</tr>';
        }

        $html .= '</tbody>';
        $html .= '</table>';

        // Calcul de la moyenne générale
        $averageGeneral = ($totalLeconCount > 0) ? number_format($totalMoyenneGenerale / $totalLeconCount, 2) : 'Aucune note';
        $pdf->writeHTML($html, true, false, false, false, '');

        // Ajouter la moyenne générale
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->SetTextColor(0, 0, 0); // Couleur noire pour le texte
        $pdf->Ln(10); // Espacement
        $pdf->Cell(0, 10, "Moyenne générale: " . $averageGeneral, 0, 1, 'C');
    }
   }


















    foreach ($secondaryStudents as $inscription) {
        // Ajouter une nouvelle page pour chaque apprenant
        $pdf->AddPage();

        
        $infos = $db->query("SELECT * FROM infos LIMIT 1");
        $info = $infos->fetchAll(PDO::FETCH_ASSOC);
        $infoNom=$info[0]['nom'];
        $infoInd=$info[0]['indicatif'];
        $infotel1=$info[0]['tel1'];
        $infotel2=$info[0]['tel2'];
        $infoAuth=$info[0]['nameggla'];
        $infotelggla=$info[0]['telggla'];
        $infoemail=$info[0]['email'];
        $infoadresse=$info[0]['adresse'];
        $infonum_auto=$info[0]['num_auto'];
        $infodevise=$info[0]['devise'];
        $infologo=$info[0]['logo'];        
        

        $pdf->Cell(0, 1, "Ecole $infoNom", 0, 1, 'C');        
        $pdf->Cell(0, 1, "DEVISE : $infodevise", 0, 1, 'C'); 
        $pdf->Cell(0, 1, "Sise à $infoadresse", 0, 1, 'C');
        $pdf->Ln(15);  
        $pdf->Image("../assets/img/$infologo", 90, 30, 30);  // 10, 10 : position, 30 : largeur (ajuster)  
        $pdf->Ln(15);
        $pdf->Cell(0, 1, "Autorisation : $infonum_auto", 0, 1, 'C');           
        $pdf->Cell(0, 1, "Tel : $infoInd  $infotel1 / $infotel2", 0, 1, 'C');    
        $pdf->Cell(0, 1, "Email : $infoemail", 0, 1, 'C');                               
        $pdf->Cell(0, 1, "_________________________________________________________________________", 0, 1, 'C');  
        $pdf->Cell(0, 1, "Bulletin de Notes ", 0, 1, 'C');              
         
        // Insérer le logo de l'école (remplacer par le chemin du logo réel)

        $pdf->Ln(10);  // Espacement après le logo

        // Informations de l'apprenant avec taille de texte agrandie
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->SetTextColor(255, 255, 255);  // Texte blanc pour les titres
        $pdf->SetFillColor(76, 175, 80);  // Couleur de fond verte claire pour les titres
        $pdf->Cell(0, 10, "Nom: " . htmlspecialchars($inscription['NomApprenant']) . " " . htmlspecialchars($inscription['PrenomApprenant']), 0, 1, 'L', 1);
        $pdf->Cell(0, 10, "Classe: " . htmlspecialchars($classeNam), 0, 1, 'L', 1);
        $pdf->Ln(5);  // Espacement

        // Créer le tableau avec les notes
        $pdf->SetFont('helvetica', '', 10);

        $html = '<table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%;">';
        $html .= '<thead>';
        $html .= '<tr style="background-color: #F1F8E9; color: #333;">';  // Fond très clair pour le tableau
        $html .= '<th style="text-align: center; padding: 8px;">Leçon / Evaluation</th>';
        foreach ($typesEvaluation as $typeEval) {
            $html .= '<th style="text-align: center; padding: 8px; background-color: #0000; color: white; font-size:10rem">' . htmlspecialchars($typeEval['libelle_type_evaluation']) . '</th>';
        }
        $html .= '<th style="text-align: center; padding: 8px; background-color:; color: black; font-size:12rem">Moyenne</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';

        // Moyenne générale de l'apprenant
        $totalMoyenneGenerale = 0;
        $totalLeconCount = 0;

        $lessons = [];
        foreach ($notes[$inscription['IdInscription']] as $note) {
            $lessons[$note['id_lecon']] = $note['libelle'];
        }

        // Affichage des leçons et calcul des moyennes
        foreach ($lessons as $lessonId => $lessonName) {
            $html .= '<tr>';
            $html .= '<td style="padding: 8px; font-weight: bold; font-size:12rem; color:#000000">' . htmlspecialchars($lessonName) . '</td>';

            $sum = 0;
            $count = 0;
            $allNotesAvailable = true;

            foreach ($typesEvaluation as $typeEval) {
                // Filtrer les notes par leçon et type d'évaluation
                $notesForLessonAndEval = array_filter($notes[$inscription['IdInscription']], function($note) use ($lessonId, $typeEval) {
                    return $note['id_lecon'] == $lessonId && $note['id_type_evaluation'] == $typeEval['id_type_evaluation'];
                });

                if (count($notesForLessonAndEval) > 0) {
                    $evalSum = 0;
                    $evalCount = 0;
                    foreach ($notesForLessonAndEval as $note) {
                        $evalSum += $note['note'];
                        $evalCount++;
                    }
                    $html .= '<td style="text-align: center; color:#000000; padding: 8px; font-size:12rem">' . number_format($evalSum / $evalCount, 2) . '</td>';
                    $sum += $evalSum;
                    $count += $evalCount;
                } else {
                    $html .= '<td style="text-align: center; color:#000000; padding: 8px; font-size:12rem">Aucune note</td>';
                    $allNotesAvailable = false;
                }
            }

            // Calcul de la moyenne de la leçon
            $averageForLesson = ($count > 0) ? number_format($sum / $count, 2) : 'Aucune note';
            $html .= '<td style="text-align: center; color:#4CAF50 ; padding: 8px; font-weight: bold; font-size:12rem">' . $averageForLesson . '</td>';

            // Ajouter à la moyenne générale
            if ($allNotesAvailable && $count > 0) {
                $totalMoyenneGenerale += $sum / $count;
                $totalLeconCount++;
            }
            $html .= '</tr>';
        }

        $html .= '</tbody>';
        $html .= '</table>';

        // Calcul de la moyenne générale
        $averageGeneral = ($totalLeconCount > 0) ? number_format($totalMoyenneGenerale / $totalLeconCount, 2) : 'Aucune note';
        $pdf->writeHTML($html, true, false, false, false, '');

        // Ajouter la moyenne générale
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->SetTextColor(0, 0, 0); // Couleur noire pour le texte
        $pdf->Ln(2); // Espacement
        $pdf->Cell(0, 10, "Moyenne générale: " . $averageGeneral, 0, 1, 'C');
        $pdf->Ln(10);  
        $datee=date('d / m / y');
        $pdf->Cell(0, 1, "Edité par $infoAuth - $infotelggla ce $datee", 0, 1, 'C');                    
    }

}
?>
