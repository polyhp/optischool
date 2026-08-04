<?php
require '../bd.php';
$idY= $_SESSION['currentY_ID_SETTINGS'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recherche = trim($_POST['recherche']);

    if (!empty($recherche)) {
        $stmt = $db->prepare("
            SELECT i.IdInscription, a.NomApprenant, a.PrenomApprenant, c.IdNiveau, c.LibelleClasse
            FROM apprenants a
            JOIN Inscription i ON a.IdApprenant = i.IdApprenant
            JOIN classes c ON i.IdClasse = c.IdClasse
            WHERE CONCAT(a.NomApprenant, ' ', a.PrenomApprenant) LIKE ?
            AND i.AnneeScolaire='$idY'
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
