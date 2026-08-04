<?php
// Inclure la bibliothèque TCPDF
require "../tcpdf/tcpdf.php";
require_once "../bd.php"; // Si tu utilises un fichier pour gérer la connexion à la base de données

// Récupérer les paramètres de l'URL
$selectedClassLibelle = isset($_GET['class']) ? $_GET['class'] : null;
$datePaiement = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Récupérer l'année scolaire actuelle
$idY = $_SESSION['currentY_ID_SETTINGS'];

// Récupérer les frais de scolarité par niveau
$scolariteQuery = "
    SELECT NIVEAU_ID, FRAIS_SCOLARITE
    FROM scolarite
    WHERE ANNEE_SCOLAIRE_ID = ?
";
$stmt = $db->prepare($scolariteQuery);
$stmt->execute([$idY]);
$scolarites = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer un tableau pour les montants par niveau
$montantsParNiveau = [];
foreach ($scolarites as $scolarite) {
    $montantsParNiveau[$scolarite['NIVEAU_ID']] = [
        'frais_scolarite' => $scolarite['FRAIS_SCOLARITE']
    ];
}

$paiementsQuery = "
    SELECT i.IdApprenant, SUM(p.MontantPaye) AS totalPaye
    FROM paiement p
    JOIN inscription i ON p.IdInscription = i.IdInscription
    WHERE p.EstAnnule = 0 AND p.DatePaiement <= ? 
    AND p.MontantPaye > 0
    AND p.AnneeScolaire = ? AND p.IdTypePaiement = 2  -- Condition ajoutée pour ne prendre que les paiements de type 2 (scolarité)
    GROUP BY i.IdApprenant
";
$stmt = $db->prepare($paiementsQuery);
$stmt->execute([$datePaiement, $idY]);
$paiements = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // idApprenant => totalPaye

// Récupérer les tranches pour chaque niveau
$tranchesQuery = "
    SELECT IdTranche, IdNiveau, DateLimitePaiement, MontantTranche
    FROM tranche
    WHERE IdNiveau IN (SELECT NIVEAU_ID FROM scolarite WHERE ANNEE_SCOLAIRE_ID = ?)
";
$stmt = $db->prepare($tranchesQuery);
$stmt->execute([$idY]);
$tranches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer un tableau pour les impayés
$impayesParClasse = [];

// Récupérer les apprenants de la classe sélectionnée
if (!empty($selectedClassLibelle)) {
    // Récupérer l'ID de la classe à partir du libellé
    $queryClassId = "SELECT IdClasse FROM classes WHERE LibelleClasse = :classLibelle";
    $stmtClass = $db->prepare($queryClassId);
    $stmtClass->execute([':classLibelle' => $selectedClassLibelle]);
    $class = $stmtClass->fetch(PDO::FETCH_ASSOC);

    if ($class) {
        $selectedClass = $class['IdClasse'];
    } else {
        die('Classe non trouvée.');
    }

    // Récupérer les apprenants de la classe sélectionnée
    $apprenantsQuery = "
        SELECT a.IdApprenant, a.NomApprenant, a.PrenomApprenant, c.LibelleClasse, c.IdNiveau
        FROM apprenants a
        JOIN inscription i ON a.IdApprenant = i.IdApprenant
        JOIN classes c ON i.IdClasse = c.IdClasse
        WHERE i.IdClasse = :classId AND i.AnneeScolaire = '$idY'
    ";
    $stmt = $db->prepare($apprenantsQuery);
    $stmt->execute([':classId' => $selectedClass]);
    $apprenants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Si aucune classe n'est spécifiée, récupérer tous les apprenants
    $apprenantsQuery = "
        SELECT a.IdApprenant, a.NomApprenant, a.PrenomApprenant, c.LibelleClasse, c.IdNiveau
        FROM apprenants a
        JOIN inscription i ON a.IdApprenant = i.IdApprenant
        JOIN classes c ON i.IdClasse = c.IdClasse AND i.AnneeScolaire = '$idY'
    ";
    $stmt = $db->prepare($apprenantsQuery);
    $stmt->execute();
    $apprenants = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer les moratoires pour les apprenants
$moratoiresQuery = "
SELECT moratoire.IdInscription, DateLimiteMoratoire
FROM moratoire LEFT JOIN inscription ON moratoire.IdInscription=inscription.IdInscription
WHERE DateLimiteMoratoire > ? AND inscription.AnneeScolaire= '$idY'
";
$stmt = $db->prepare($moratoiresQuery);
$stmt->execute([$datePaiement]);
$moratoires = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // IdInscription => DateLimiteMoratoire

foreach ($apprenants as $apprenant) {
    // Montant payé par l'apprenant
    $montantPaye = isset($paiements[$apprenant['IdApprenant']]) ? $paiements[$apprenant['IdApprenant']] : 0;

    // Récupérer les tranches spécifiques à ce niveau
    $montantDues = 0;

    foreach ($tranches as $tranche) {
        if ($tranche['IdNiveau'] == $apprenant['IdNiveau'] && $tranche['DateLimitePaiement'] < $datePaiement) {
            $montantDues += $tranche['MontantTranche'];
        }
    }

    // Si le montant dû n'est pas payé, on l'ajoute à la liste des impayés
    if ($montantPaye < $montantDues) {
        $classe = $apprenant['LibelleClasse'];
        if (!isset($impayesParClasse[$classe])) {
            $impayesParClasse[$classe] = [
                'totalDues' => 0,
                'apprenants' => []
            ];
        }
        $impayesParClasse[$classe]['totalDues'] += $montantDues; // Ajouter le montant dû

        // Vérifier s'il y a un moratoire
        $hasMoratoire = array_key_exists($apprenant['IdApprenant'], $moratoires);

        // Ajouter l'apprenant à la liste des impayés
        $impayesParClasse[$classe]['apprenants'][] = [
            'nom' => $apprenant['NomApprenant'],
            'prenom' => $apprenant['PrenomApprenant'],
            'totalPaye' => $montantPaye,
            'montantDues' => $montantDues,
            'moratoire' => $hasMoratoire ? 'Moratoire' : '▬' // Indiquer s'il y a un moratoire
        ];
    }
}

// Créer une instance de TCPDF
// Créer une instance de TCPDF
$pdf = new TCPDF();

// Définir les paramètres du document
$pdf->SetTitle('Liste des impayés (Scolarité)');
$pdf->SetMargins(10, 10, 10);

// Ajouter une page d'introduction (facultatif)
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 16);

// Titre principal
$pdf->Cell(0, 10, 'LISTE DES IMPAYES (SCOLARITE)', 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, 'Date de référence : ' . $datePaiement, 0, 1, 'L');
$pdf->Ln(10);

// Affichage de la classe
//$pdf->Cell(0, 10, 'Classe : ' . ($selectedClassLibelle ? $selectedClassLibelle : 'Toutes les classes'), 0, 1, 'L');
//$pdf->Ln(20);

// Si des impayés existent, on les affiche
if (count($impayesParClasse) > 0) {

    // Remplir les données pour chaque classe séparément
    foreach ($impayesParClasse as $classe => $data) {

        // Ajouter une nouvelle page pour chaque classe
       // $pdf->AddPage();

        // Titre de la classe
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, 'Classe : ' . $classe, 0, 1, 'L');
        $pdf->Ln(5);

        // Détails des impayés pour la classe
        $pdf->SetFont('helvetica', '', 10);
        
        // Début du tableau
        $pdf->SetFillColor(240, 240, 240); // Couleur de fond pour les entêtes
        $pdf->SetTextColor(0, 0, 0); // Couleur du texte
        $pdf->SetDrawColor(200, 200, 200); // Couleur des bordures
        $pdf->SetLineWidth(0.5);

        // Entêtes du tableau
        $pdf->Cell(40, 10, 'Nom', 1, 0, 'C', 1);
        $pdf->Cell(40, 10, 'Prénom', 1, 0, 'C', 1);
        $pdf->Cell(40, 10, 'Total Payé', 1, 0, 'C', 1);
        $pdf->Cell(40, 10, 'Montant Dû', 1, 1, 'C', 1);

        // Réinitialiser la couleur du texte pour les lignes de données
        $pdf->SetTextColor(0, 0, 0);

        // Remplir les données
        foreach ($data['apprenants'] as $apprenant) {
            $pdf->Cell(40, 10, $apprenant['nom'], 1, 0, 'C');
            $pdf->Cell(40, 10, $apprenant['prenom'], 1, 0, 'C');
            $pdf->Cell(40, 10, number_format($apprenant['totalPaye'], 0, '.', '.') . ' F', 1, 0, 'C');
            $pdf->Cell(40, 10, number_format($apprenant['montantDues'], 0, '.', '.') . ' F', 1, 1, 'C');
        }

        // Récapitulatif des montants dus pour cette classe
        $pdf->Ln(10);
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 10, 'Récapitulatif des montants dus pour la classe ' . $classe, 0, 1, 'L');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(40, 10, 'Classe', 1, 0, 'C', 1);
        $pdf->Cell(40, 10, 'Montant Total Dû', 1, 1, 'C', 1);

        $pdf->Cell(40, 10, $classe, 1, 0, 'C');
        $pdf->Cell(40, 10, number_format($data['totalDues'], 2, '.', '.') . ' F', 1, 1, 'C');

        $pdf->Ln(10);
    }

} else {
    // Si aucun impayé trouvé
    $pdf->Cell(0, 10, 'Aucun impayé trouvé', 0, 1, 'C');
}

// Fermer et générer le PDF
$pdf->Output('impayes_scolarite.pdf', 'I');
