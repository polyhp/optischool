<?php
require '../../bd.php';

$query = "SELECT IdClasse, LibelleClasse FROM classes";
$result = $db->query($query);
$classes = $result->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($classes);
?>
