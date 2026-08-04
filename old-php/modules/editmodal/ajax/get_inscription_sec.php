<?php
include('../../bd.php');
$idY= $_SESSION['currentY_ID_SETTINGS'];

// Récupérer l'ID de la classe
$classeId = isset($_GET['classe']) ? $_GET['classe'] : '';

if ($classeId) {
    // Récupérer les inscriptions de la classe
    $query = "SELECT inscription.IdInscription, inscription.IdClasse, inscription.Etat, inscription.Statut,
                     inscription.AnneeScolaire, apprenants.NomApprenant, apprenants.PrenomApprenant
              FROM inscription
              JOIN classes ON inscription.IdClasse = classes.IdClasse
              JOIN apprenants ON inscription.IdApprenant = apprenants.IdApprenant
              WHERE inscription.IdClasse = :classeId
              AND inscription.Etat != 'abandon' AND inscription.Etat != 'transfert' AND
              AnneeScolaire='$idY' ";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':classeId', $classeId, PDO::PARAM_INT);
    $stmt->execute();

    // Récupérer les résultats des inscriptions
    $inscriptions = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $inscriptions[] = $row;
    }

    // Récupérer les leçons associées à la classe
    // Joindre la table `lecon` avec la table `cours` pour obtenir le libellé du cours
    $query = "SELECT lecon.id_lecon, cours.libellecours, lecon.coef
              FROM lecon
              JOIN cours ON lecon.idcours = cours.idcours
              WHERE lecon.id_niveau = (SELECT IdNiveau FROM classes WHERE IdClasse = :classeId)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':classeId', $classeId, PDO::PARAM_INT);
    $stmt->execute();

    // Récupérer les résultats des leçons
    $lecons = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $lecons[] = $row;
    }

    // Retourner les résultats au format JSON
    echo json_encode([
        'inscriptions' => $inscriptions,
        'lecons' => $lecons
    ]);
}
?>
