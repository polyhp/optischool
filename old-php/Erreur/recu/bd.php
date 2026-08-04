<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $db = new PDO('mysql:host=localhost;dbname=glafrique_cashclass', 'glafrique_cashclass', 'glafrique_cashclass@2025');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("SET NAMES utf8mb4");
    
} catch(PDOException $e) {
    die('Erreur BD : ' . $e->getMessage());
}
?>