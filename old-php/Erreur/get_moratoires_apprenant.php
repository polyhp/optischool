<?php
// modules/ajax/get_moratoires_apprenant.php - VERSION TEST SIMPLE

// 1. Activer toutes les erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. En-tête JSON
header('Content-Type: application/json; charset=utf-8');

// 4. Simuler une réponse
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$data = [
    'test' => 'ok',
    'id_reçu' => $id,
    'message' => 'Fonctionne !'
];

echo json_encode($data);
exit;
?>