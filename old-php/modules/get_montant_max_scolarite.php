<?php  
require '../bd.php'; // Inclure la connexion à la base de données  

if ($_SERVER["REQUEST_METHOD"] == "POST") {  
    $idInscription = $_POST['idInscription']; // ID de l'inscription  

    if (empty($idInscription)) {  
        echo json_encode(['error' => 'Paramètres manquants: ID d\'inscription.']);  
        exit;  
    }  

    // Récupérer l'ID du niveau depuis l'inscription  
    $stmt = $db->prepare("  
        SELECT n.IdNiveau   
        FROM inscription i  
        LEFT JOIN classes c ON i.IdClasse = c.IdClasse  
        LEFT JOIN niveaux n ON c.IdNiveau = n.IdNiveau  
        WHERE i.IdInscription = ?  
    ");  
    $stmt->execute([$idInscription]);  
    $result = $stmt->fetch(PDO::FETCH_ASSOC);  

    if ($result) {  
        $idNiveau = $result['IdNiveau'];  

        // Récupérer le montant maximal pour la scolarité d'une classe  
        $stmt2 = $db->prepare("SELECT FRAIS_SCOLARITE as MontantMax FROM scolarite WHERE NIVEAU_ID = ? AND ANNEE_SCOLAIRE_ID='$idY'");  
        $stmt2->execute([$idNiveau]);
        $result2 = $stmt2->fetch(PDO::FETCH_ASSOC);  

        if ($result2) {  
            $montantMax = $result2['MontantMax'];  

            // Vérifier que le montant maximal est un nombre valide  
            if (!is_numeric($montantMax)) {  
                echo json_encode(['error' => 'Erreur: Montant maximal non valide.']);  
                exit;  
            }  

            // Calculer le montant total déjà payé pour la scolarité (ID Type Paiement = 2)  
            $stmt3 = $db->prepare("SELECT SUM(MontantPaye) as TotalPaye FROM paiement WHERE IdInscription = ? AND IdTypePaiement = 2 AND EstAnnule = 0 AND IdInscription='$idY'");  
            $stmt3->execute([$idInscription]);  
            $result3 = $stmt3->fetch(PDO::FETCH_ASSOC);  

            $totalPaye = $result3['TotalPaye'] ? $result3['TotalPaye'] : 0;  

            // Vérifier que le montant payé est un nombre valide  
            if (!is_numeric($totalPaye)) {  
                echo json_encode(['error' => 'Erreur: Total payé non valide.']);  
                exit;  
            }  

            // Calculer le montant restant à payer  
            $montantRestant = $montantMax - $totalPaye;  

            // Si tout est correct, retourner le montant restant  
            echo json_encode(['montantRestant' => max(0, $montantRestant)]);  
        } else {  
            echo json_encode(['error' => 'Erreur: Aucun montant trouvé pour ce niveau.']);  
        }  
    } else {  
        echo json_encode(['error' => 'Erreur: Aucun niveau trouvé pour cette inscription.']);  
    }  
} else {  
    echo json_encode(['error' => 'Requête non valide.']);  
}  
?>
