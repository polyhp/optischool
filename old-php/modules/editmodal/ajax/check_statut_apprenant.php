<?php
// Connexion à la base de données
require '../../bd.php';  
// Récupérer l'ID de l'apprenant passé en paramètre
$idApprenant = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($idApprenant > 0) {
    // Préparer et exécuter la requête pour obtenir le statut de l'apprenant
    $stmt = $db->prepare("SELECT Statut FROM inscription WHERE IdInscription = :id");
    $stmt->execute(['id' => $idApprenant]);
    $apprenant = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($apprenant) {
        // Vérifier le statut et renvoyer une réponse JSON
        $statut = ($apprenant['Statut'] === 'ancien') ? 'ancien' : 'nouveau';
        echo json_encode(['statut' => $statut]);
    } else {
        // Si l'apprenant n'est pas trouvé, on retourne un statut par défaut
        echo json_encode(['statut' => 'nouveau']);
    }
} else {
    echo json_encode(['statut' => 'nouveau']);
}
?>
