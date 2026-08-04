<?php 

// Récupérer l'ID de l'année scolaire actuelle depuis la session
$idY = $_SESSION['currentY_ID_SETTINGS']; 
// Récupérer l'année scolaire courante
$query = "SELECT * FROM anneescolaire WHERE IdAnneeScolaire = ?";
$stmt = $db->prepare($query);
$stmt->execute([$idY]);
$currentYear = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier si l'année courante existe
if (!$currentYear) {
    echo "L'année scolaire courante n'est pas valide.";
    exit;
}

// Récupérer l'année scolaire précédente en fonction de la date de fin de l'année courante
$query = "SELECT * FROM anneescolaire WHERE DateFin < ? ORDER BY DateFin DESC LIMIT 1";
$stmt = $db->prepare($query);
$stmt->execute([$currentYear['DateDebut']]);  // On cherche l'année qui se termine avant le début de l'année courante
$previousYear = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérification si une année précédente valide a été trouvée
if ($previousYear) {
    //exit;

    ?>






<!-- Front-end pour afficher la boite de réactualisation -->
<div class="container mt-4">
    <h2>Réactualisation des Inscriptions</h2>
    <p>Réactualisation de l'année scolaire <strong><?= $previousYear['libelle'] ?></strong> vers <strong><?= $currentYear['libelle'] ?></strong>.</p>
    <button class="btn btn-primary" id="reactualiserBtn">Réactualiser les Inscriptions</button>
</div>


<?php
}

?>