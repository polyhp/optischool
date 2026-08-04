<?php
require '../../bd.php'; // Assurez-vous d'inclure votre connexion PDO à la base de données

try {
    $query = "
        SELECT 
            SUM(CASE WHEN presence_matin = 1 THEN 1 ELSE 0 END) AS present_matin,
            SUM(CASE WHEN presence_soir = 1 THEN 1 ELSE 0 END) AS present_soir,
            SUM(CASE WHEN gender = 'boy' AND (presence_matin = 0 OR presence_soir = 0) THEN 1 ELSE 0 END) AS absent_boys,
            SUM(CASE WHEN gender = 'girl' AND (presence_matin = 0 OR presence_soir = 0) THEN 1 ELSE 0 END) AS absent_girls
        FROM attendance_table"; // Adaptez à votre table de présence

    $stmt = $db->prepare($query);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    $response = [
        'boys' => [
            'present' => $data['present_matin'] + $data['present_soir'],
            'absent' => $data['absent_boys']
        ],
        'girls' => [
            'present' => $data['present_matin'] + $data['present_soir'],
            'absent' => $data['absent_girls']
        ]
    ];

    header('Content-Type: application/json');
    echo json_encode($response);

} catch (PDOException $e) {
    // Gérer l'erreur
    http_response_code(500);
    echo json_encode(['error' => 'Erreur de base de données: ' . $e->getMessage()]);
}
?>
