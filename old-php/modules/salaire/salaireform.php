<?php
$idY= $_SESSION['currentY_ID_SETTINGS'];
$emps=$db->query('SELECT idemploye,nom,prenom,sexe,tel,adresse,photo,libelletypesemploye as type FROM employes JOIN typesemploye ON employes.idtypesemploye = typesemploye.idtypesemploye');

// Récupération des frais d'inscription et des scolarités existants
//$scolarites = $db->query("SELECT NIVEAU_ID,FRAIS_INSCRIPTION, FRAIS_INSCRIPTION, FRAIS_SCOLARITE FROM scolarite WHERE ANNEE_SCOLAIRE_ID='$idY' ")->fetchAll(PDO::FETCH_ASSOC);

/* Transformation des données en tableau associatif
$scolaritesArray = [];
foreach ($scolarites as $scolarite) {
    $scolaritesArray[$scolarite['NIVEAU_ID']] = [
        'FRAIS_INSCRIPTION' => $scolarite['FRAIS_INSCRIPTION'],
        'FRAIS_SCOLARITE' => $scolarite['FRAIS_SCOLARITE'],
    ];
}
*/
?>

<form action="modules/salaire/salairesave.php" method="POST">
    <div class="card">
        <div class="card-header d-flex" style="justify-content:space-between">
            <div class="card-title"><h5 class="fw-bold">DEFINIR LES SALAIRES</h5></div>
            <?php if (isset($successMsg)) { ?>
                <div class="text text-success"><strong><?php echo $successMsg; ?></strong></div>
            <?php } ?>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered ">
                <thead>
                    <tr>
                        <th class="bg-primary text-light">Employe</th>
                        <th class="bg-primary text-light">Fonction</th>
                        <th class="bg-primary text-light">Salaire</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($emp = $emps->fetch()) { 
                        $empId = $emp['idemploye'];
                       // $fraisInscription = isset($scolaritesArray[$empId]) ? $scolaritesArray[$empId]['FRAIS_INSCRIPTION'] : '';
                       // $scolarite = isset($scolaritesArray[$empId]) ? $scolaritesArray[$empId]['FRAIS_SCOLARITE'] : '';
                    ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= $emp['nom'].' '.$emp['prenom'] ?></td>
                            <td class="text-primary">
                                <?= $emp['type'] ?>
                            </td>
                            <td class="text-primary">
                                <input class="text-dark  form-control" type="number" name="mt[<?= $empId ?>]" value="" placeholder="Ex : 50000">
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





