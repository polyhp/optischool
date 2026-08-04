<?php
// Vérifiez si les données ont été soumises
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les montants et dates limites
    $montants = $_POST['montant'] ?? [];
    $datesLimite = $_POST['date_limite'] ?? [];

    // Préparer la requête de mise à jour
    $updateQuery = "UPDATE Tranche SET MontantTranche = :montant, DateLimitePaiement = :dateLimite WHERE IdTranche = :idTranche AND IdAnneeScolaire= '$idY'";
    $stmt = $db->prepare($updateQuery);

    // Boucle à travers les montants et dates limites pour effectuer les mises à jour
    foreach ($montants as $idTranche => $montant) {
        $dateLimite = $datesLimite[$idTranche];

        // Exécutez la mise à jour pour chaque tranche
        $stmt->execute([
            ':montant' => $montant,
            ':dateLimite' => $dateLimite,
            ':idTranche' => $idTranche
        ]);
    }
}

// Requête pour récupérer les tranches et les niveaux associés
$tranches = $db->query("
    SELECT
        N.IdNiveau, T.IdTranche,
        N.Code AS CodeNiveau,
        N.Libelle AS LibelleNiveau,
        T.MontantTranche,
        DATE_FORMAT(T.DateLimitePaiement, '%Y-%m-%d') AS DateLimite
    FROM Niveaux N
    LEFT JOIN Tranche T ON N.IdNiveau = T.IdNiveau
    WHERE T.IdAnneeScolaire='$idY'
    ORDER BY N.Code, T.DateLimitePaiement ASC;
");

// Requête pour récupérer les frais de scolarité pour chaque niveau
$scolariteQuery = $db->query("
SELECT NIVEAU_ID, FRAIS_SCOLARITE 
FROM scolarite WHERE
ANNEE_SCOLAIRE_ID='$idY'
");

$scolariteData = [];
while ($scolariteRow = $scolariteQuery->fetch()) {
    $scolariteData[$scolariteRow['NIVEAU_ID']] = $scolariteRow['FRAIS_SCOLARITE'];
}

// Requete pour recuperer les tranches déjà creer pour chaque niveau
$trancheQuery = $db->query("
    SELECT IdNiveau, SUM(MontantTranche) AS TotalMontantTranche
    FROM tranche 
    WHERE tranche.IdAnneeScolaire='$idY'    
    GROUP BY IdNiveau
");
$trancheData = [];
while ($trancheRow = $trancheQuery->fetch()) {
    $trancheData[$trancheRow['IdNiveau']] = $trancheRow['TotalMontantTranche'];
}

?>

<div class="row">
 <div class="">
 <center><div class="container" style="box-shadow:0px 2px 5px 2px grey">
    <p class="text-dark fw-bold;">
    <i class="fa fa-pencil-alt"></i>
    Appuyer pour creer les tranches
    </p>
    <hr class="mb-4">
  <!-- Formulaire pour soumettre toutes les tranches -->
  <form action="tranche/insert_tranches.php" class="" method="POST" class="mt-4">
    <?= $message??' ' ?>
    <?php 
    // Connexion à  la base de données
    // $db = new PDO(...); // Assurez-vous de remplacer cela par votre propre connexion.

    $query = "SELECT * FROM niveaux";
    $result = $db->query($query);

    if ($result->rowCount() > 0) {
        while($row = $result->fetch()) {
            // Récupération des frais de scolarité pour ce niveau
            $fraisScolarite = isset($scolariteData[$row['IdNiveau']]) ? $scolariteData[$row['IdNiveau']] : 0;
            $fraisScolariteAff = isset($scolariteData[$row['IdNiveau']]) ? intVal($scolariteData[$row['IdNiveau']]) : 0;
            $fraisTranche = isset($trancheData[$row['IdNiveau']]) ? $trancheData[$row['IdNiveau']] : 0;
            $fraisScolarite=intVal($fraisScolarite).'4444'.intVal($fraisTranche);
            echo '<div class="niveau-item" style="border:none">';
            echo '<div class="form-check">';
            echo '<input type="checkbox" style="border:2px solid green; display:none;" class="form-check-input" id="niveau-' . $row['IdNiveau'] . '" name="niveau" onclick="showTrancheForm(' . $row['IdNiveau'] . ')" data-frais-scolarite="' . $fraisScolarite . '">';
            echo '<label class="form-check-label text-primary" for="niveau-' . $row['IdNiveau'] . '">' . $row['Code'] . ' - Frais Scolarité: ' . $fraisScolariteAff.' F' . '</label>';
            echo '</div>';
            
            // Formulaire pour chaque niveau
            echo '<div id="tranche-form-' . $row['IdNiveau'] . '" class=" p-3 mt-3" style="display:none; background:#F5F5DC">';
            echo '<label for="nbTranches-' . $row['IdNiveau'] . '">Combien de tranche</label>';
            echo '<input type="number" value)"0" placeholder="?" style="border: 2px double black" class="form-control w-25 d-inline" id="nbTranches-' . $row['IdNiveau'] . '" min="1" max="20" onkeyup="generateTrancheFields(' . $row['IdNiveau'] . ')">';
            echo '<div id="tranche-fields-' . $row['IdNiveau'] . '" class="tranche-fields"></div>';
            echo '</div>';
            
            echo '</div>';
        }
    } else {
        echo "<div class='alert alert-warning'>Aucun niveau trouvé.</div>";
    }
    ?>

     <!-- Des champs cachés seront ajoutés ici par JavaScript pour chaque tranche -->
       
        <input type="submit" style="border-radius:none" class="btn btn-primary" value="Enregistrer les Tranches">
    </form>
</div></center>
 </div>
</div>
<hr><br><br>


<div class="row">
    <div class="table-responsive">
        <h3 class="text-center">Tranches déjà créées</h3>
        <form action="" method="POST"> <!-- Action pour le formulaire, envoie à la même page -->
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th class="bg-primary text-light">Classe</th>
                        <th class="bg-primary text-light">Tranche</th>
                        <th class="bg-primary text-light">Montant</th>
                        <th class="bg-primary text-light">Délai</th>
                    </tr>
                </thead>
                <tbody>
    <?php 
    // Stocker les informations des tranches par niveau dans un tableau
    $detailsTranches = [];
    while ($row = $tranches->fetch(PDO::FETCH_ASSOC)) {
        $idNiveau = $row['IdNiveau'];

        if (!isset($detailsTranches[$idNiveau])) {
            $detailsTranches[$idNiveau] = [
                'CodeNiveau' => $row['CodeNiveau'],
                'LibelleNiveau' => $row['LibelleNiveau'],
                'Tranches' => []
            ];
        }
        $detailsTranches[$idNiveau]['Tranches'][] = [
            'Montant' => $row['MontantTranche'],
            'DateLimite' => $row['DateLimite'],
            'IdTranche' => $row['IdTranche'] // Récupérer l'ID de la tranche
        ];
    }

    // Affichage des tranches par niveau avec numérotation
    foreach ($detailsTranches as $niveau) {
        $rowCount = count($niveau['Tranches']);
        $first = true;

        // Tri des tranches par date limite de paiement
        usort($niveau['Tranches'], function ($a, $b) {
            return strtotime($a['DateLimite']) - strtotime($b['DateLimite']);
        });

        $trancheNumber = 1;
        $sommeMontants = isset($trancheData[$niveau['CodeNiveau']]) ? $trancheData[$niveau['CodeNiveau']] : 0;
        $fraisScolarite = isset($scolariteData[$niveau['CodeNiveau']]) ? $scolariteData[$niveau['CodeNiveau']] : 0;

        foreach ($niveau['Tranches'] as $tranche) {
            echo '<tr>';
            if ($first) {
                // Affiche le niveau uniquement dans la première ligne
                echo '<td rowspan="' . $rowCount . '" class="' . ($sommeMontants > $fraisScolarite ? 'text-danger' : '') . '">' . htmlspecialchars($niveau['CodeNiveau']) . '</td>';
                $first = false;
            }
            // Champ caché pour l'ID de la tranche
            echo '<td>Tranche ' . $trancheNumber . '</td>';
            echo '<td><input type="number" name="montant[' . $tranche['IdTranche'] . ']" value="' . htmlspecialchars($tranche['Montant']) . '" class="form-control"></td>';
            echo '<td><input type="date" name="date_limite[' . $tranche['IdTranche'] . ']" value="' . htmlspecialchars($tranche['DateLimite']) . '" class="form-control"></td>';
            echo '</tr>';

            $trancheNumber++; // Incrémente le numéro de tranche
        }
        // Ligne de séparation à la fin du niveau
        echo '<tr class="table-primary"><td colspan="5"></td></tr>';
    }
    ?>
</tbody>

            </table>
            <!-- Bouton Enregistrer -->
            <div class="text-center mt-3">
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>


