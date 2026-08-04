<?php  
// Récupérer le montant maximal pour l'inscription d'une classe  
$stmt2 = $db->prepare("SELECT FRAIS_INSCRIPTION AS MontantMax FROM scolarite WHERE NIVEAU_ID = ? AND ANNEE_SCOLAIRE_ID='$idY' ");  
$stmt2->execute([$niveau]);
$result2 = $stmt2->fetch(PDO::FETCH_ASSOC);  

if ($result2) {  
    $montantMax = $result2['MontantMax'];  

    // Vérifier que le montant maximal est un nombre valide  
    if (!is_numeric($montantMax)) {  
        echo json_encode(['error' => 'Erreur: Montant maximal non valide.']);  
        exit;  
    }  

    // Calculer le montant total déjà payé pour l'inscription (ID Type Paiement = 1)  
    $stmt3 = $db->prepare("SELECT SUM(MontantPaye) AS TotalPaye FROM paiement WHERE IdInscription = ?
     AND IdTypePaiement = 1 AND EstAnnule = 0 AND IdInscription='$idY'");  
    $stmt3->execute([$apprenantId]);  
    $result3 = $stmt3->fetch(PDO::FETCH_ASSOC);  

    $totalPaye = $result3['TotalPaye'] ? $result3['TotalPaye'] : 0;  

    // Vérifier que le montant payé est un nombre valide  
    if (!is_numeric($totalPaye)) {  
        echo json_encode(['error' => 'Erreur: Total payé non valide.']);  
        exit;  
    }  

    // Calculer le montant restant à payer  
    $montantRestant = $montantMax - $totalPaye;  

    // Retourner le montant restant sous forme JSON (ajoutez ce retour si nécessaire)
    echo json_encode(['montantRestant' => $montantRestant]);  
} 
?>
