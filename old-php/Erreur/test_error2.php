<?php // PAS d'espace avant cette ligne !
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Test PHP...<br>";

$bdPath = __DIR__ . '/bd.php';
echo "Chemin testé : $bdPath<br>";

if (file_exists($bdPath)) {
    require_once $bdPath;
    echo "BD.php chargé<br>";
} else {
    echo "BD.php NON TROUVÉ<br>";
}

if (isset($db)) {
    echo "Connexion BD OK<br>";
}
?>