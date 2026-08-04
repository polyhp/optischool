<?php
// Exemple de fonction pour convertir en majuscules
function strtoupper_array($data) {
    if (is_array($data)) {
        return array_map('strtoupper_array', $data);
    } else {
        return strtoupper($data);
    }
}

// Vérifiez si les données sont soumises
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_POST = strtoupper_array($_POST);
}

// Ou si vous récupérez des données par GET, vous pouvez faire la même chose
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $_GET = strtoupper_array($_GET);
}

// Ne pas oublier de sécuriser vos données avant l'insertion
// Utilisez par exemple mysqli_real_escape_string ou des requêtes préparées
?>
