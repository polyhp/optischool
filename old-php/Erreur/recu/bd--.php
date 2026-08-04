<?php
session_start();

try {
    $db = new pdo('mysql:host=localhost;dbname=glafrique_cashclass', 'glafrique_cashclass', 'glafrique_cashclass@2025');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Désactiver ONLY_FULL_GROUP_BY
    //$db->exec("SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");
    
    // FORCER L'ENCODAGE UTF-8
    $db->exec("SET NAMES utf8mb4");
    $db->exec("SET CHARACTER SET utf8mb4");
    
} catch(PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
?>