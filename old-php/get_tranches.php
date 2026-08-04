<?php
require "../../bd.php";

if (isset($_GET['apprenantId'])) {
    $apprenantId = $_GET['apprenantId'];

    // Requête pour récupérer les tranches ouvertes non encore totalement payées pour l'apprenant
    $query = "
        SELECT t.IdTranche, t.MontantTranche, IFNULL(SUM(p.montant), 0) AS montant_paye
        FROM tranche t
        LEFT JOIN paiements p ON p.IdTranche = t.IdTranche AND p.IdApprenant = :apprenantId
        WHERE t.IdNiveau = (
            SELECT c.IdNiveau
            FROM inscription i
            JOIN classes c ON i.IdClasse = c.iIdClasse
            WHERE i.IdApprenant = :apprenantId
            LIMIT 1
        )
        GROUP BY t.IdTranche
        HAVING (t.MontantTranche - montant_paye) > 0"; // Seules les tranches qui ne sont pas totalement payées

    $stmt = $db->prepare($query);
    $stmt->bindParam(':apprenantId', $apprenantId, PDO::PARAM_INT);
    $stmt->execute();
    
    $tranches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retourner les données sous forme de JSON
    header('Content-Type: application/json');
    echo json_encode($tranches);
}
?>
