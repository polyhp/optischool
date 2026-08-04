<?php
require '../bd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recherche = trim($_POST['recherche']);
    $idY=$_SESSION['currentY_ID_SETTINGS'];
    if (!empty($recherche)) {
        $stmt = $db->prepare("
            SELECT i.IdInscription, i.AnneeScolaire, a.NomApprenant, a.PrenomApprenant, c.IdNiveau, c.LibelleClasse
            FROM apprenants a
            JOIN Inscription i ON a.IdApprenant = i.IdApprenant
            JOIN classes c ON i.IdClasse = c.IdClasse
            WHERE AnneeScolaire= '$idY' AND CONCAT(a.NomApprenant, ' ', a.PrenomApprenant) LIKE ?
        ");
        $stmt->execute(["%$recherche%"]);
        $apprenants = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = [];
        foreach ($apprenants as $apprenant) {
            $results[] = [
                'value' => $apprenant['IdInscription'],
                'label' => $apprenant['NomApprenant'] . ' ' . $apprenant['PrenomApprenant'] . ' ' . $appr['LibelleClasse'],
                'customProperties' => ['niveau' => $apprenant['IdNiveau']]
            ];
        }

        echo json_encode($results);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
