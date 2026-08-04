<?php require_once '../../bd.php';
if (isset($_GET['classe']) && isset($_GET['type_evaluation']) && isset($_GET['lecon'])) {
    $classeId = $_GET['classe'];
    $typeEvaluation = $_GET['type_evaluation'];
    $leconId = $_GET['lecon'];

    // Requête pour récupérer les notes existantes pour cette classe, type d'évaluation et leçon
    $query = "SELECT id_note, id_inscription, note 
              FROM notes 
              WHERE id_classe = :classeId 
              AND id_type_evaluation = :typeEvaluation 
              AND id_lecon = :leconId";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':classeId', $classeId, PDO::PARAM_INT);
    $stmt->bindParam(':typeEvaluation', $typeEvaluation, PDO::PARAM_INT);
    $stmt->bindParam(':leconId', $leconId, PDO::PARAM_INT);
    $stmt->execute();

    $notesData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Vérifier si des résultats existent
    if ($notesData) {
        echo json_encode([
            'status' => 'success',
            'notes' => $notesData
        ]);
    } else {
        echo json_encode([
            'status' => 'no_data'
        ]);
    }

    exit;
}
