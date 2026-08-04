<?php
require_once '../../bd.php'; // Assurez-vous d'inclure votre fichier de connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $idInscription = $_POST['apprenant'];
    $dateLimite = $_POST['dateLimite'];
    $dateSaisie = date('Y-m-d'); // Date système
    $detailMoratoire = $_POST['detailMoratoire'];

    try {
        // Préparer la requête d'insertion
        $stmt = $db->prepare("INSERT INTO Moratoire (IdInscription, DateLimiteMoratoire, DateSaisieMoratoire, DetailMoratoire) VALUES (?, ?, ?, ?)");
        $stmt->execute([$idInscription, $dateLimite, $dateSaisie, $detailMoratoire]);

        // Redirection ou message de succès
        header("Location: ../../paie.php?alertSuccess=Moratoire enregistré avec succès");
    } catch (PDOException $e) {
        // Gestion des erreurs
        header("Location: ../../paie.php?alert=Erreur ");
    }
}
?>
