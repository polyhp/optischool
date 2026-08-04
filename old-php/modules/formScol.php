<?php
// Récupération des niveaux
$niveaux = $db->query("SELECT * FROM niveaux");
$idY= $_SESSION['currentY_ID_SETTINGS'];

// Récupération des frais d'inscription et des scolarités existants
$scolarites = $db->query("SELECT NIVEAU_ID,FRAIS_INSCRIPTION, FRAIS_INSCRIPTION, FRAIS_SCOLARITE FROM scolarite WHERE ANNEE_SCOLAIRE_ID='$idY' ")->fetchAll(PDO::FETCH_ASSOC);

// Transformation des données en tableau associatif
$scolaritesArray = [];
foreach ($scolarites as $scolarite) {
    $scolaritesArray[$scolarite['NIVEAU_ID']] = [
        'FRAIS_INSCRIPTION' => $scolarite['FRAIS_INSCRIPTION'],
        'FRAIS_SCOLARITE' => $scolarite['FRAIS_SCOLARITE'],
    ];
}
?>

<form action="definirScolarite.php" method="POST">
    <div class="card">
        <div class="card-header d-flex" style="justify-content:space-between">
            <div class="card-title"><h5 class="fw-bold">scolarités par Classes</h5></div>
            <?php if (isset($successMsg)) { ?>
                <div class="text text-success"><strong><?php echo $successMsg; ?></strong></div>
            <?php } ?>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered ">
                <thead>
                    <tr>
                        <th class="bg-primary text-light">Niveau</th>
                        <th class="bg-primary text-light">Frais d'inscription</th>
                        <th class="bg-primary text-light">Scolarité</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($niveau = $niveaux->fetch()) { 
                        $niveauId = $niveau['IdNiveau'];
                        $fraisInscription = isset($scolaritesArray[$niveauId]) ? $scolaritesArray[$niveauId]['FRAIS_INSCRIPTION'] : '';
                        $scolarite = isset($scolaritesArray[$niveauId]) ? $scolaritesArray[$niveauId]['FRAIS_SCOLARITE'] : '';
                    ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= $niveau['Code'] ?></td>
                            <td class="text-primary">
                                <input type="number" class="text-dark form-control" name="insc[<?= $niveauId ?>]" value="<?= $fraisInscription ?>" placeholder="Ex : 5000">
                            </td>
                            <td class="text-primary">
                                <input class="text-dark  form-control" type="number" name="scol[<?= $niveauId ?>]" value="<?= $scolarite ?>" placeholder="Ex : 50000">
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="card-action d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" style="width:150px;" name="saveScol">ENREGISTRER</button>
            </div>
        </div>
    </div>
</form>

<?php include_once "tranche.php"; ?>




