<?php
require '../bd.php'; // Inclure votre connexion à la base de données

// Vérifier si l'ID de paiement a été fourni
if (isset($_POST['idPaiement'])) {
    $idPaiement = $_POST['idPaiement'];

    try {
        // Préparer la requête pour marquer le paiement comme annulé
        $query = "UPDATE paiement SET EstAnnule = 1 WHERE IdPaiement = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$idPaiement]);

        // Vérifier si la mise à jour a réussi
        if ($stmt->rowCount() > 0) {
            echo "Le paiement a été annulé avec succès.";
        } else {
            echo "Aucun paiement trouvé avec cet ID.";
        }
    } catch (Exception $e) {
        echo "Erreur lors de l'annulation du paiement : " . $e->getMessage();
    }
} else {
    echo "ID de paiement non fourni.";
}
?>
