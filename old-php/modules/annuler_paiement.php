<?php
require '../bd.php'; // Inclure votre connexion à la base de données
$idY=$_SESSION['currentY_ID_SETTINGS'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idPaiement = $_POST['idPaiement'];

    try {
        // Récupérer les informations du paiement à annuler
        $stmt = $db->prepare("SELECT * FROM Paiement WHERE IdPaiement = ?");
        $stmt->execute([$idPaiement]);
        $paiement = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($paiement) {
            // Insérer une ligne avec le montant négatif
            $stmtAnnuler = $db->prepare("INSERT INTO Paiement (IdInscription, IdTypePaiement, DatePaiement, DateSaisie, MontantPaye, IdTranche,AnneeScolaire) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmtAnnuler->execute([$paiement['IdInscription'], $paiement['IdTypePaiement'], $paiement['DatePaiement'], date('Y-m-d'), -$paiement['MontantPaye'], $paiement['IdTranche'], $idY]);

            $query = "UPDATE paiement SET EstAnnule = 1 WHERE IdPaiement = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$idPaiement]);
            echo "Paiement Annulé";
        } else {
            echo "Paiement non trouvé.";
        }
    } catch (PDOException $e) {
        echo "Erreur: " . $e->getMessage();
    }
} else {
    echo "Méthode non autorisée.";
}
?>
