<?php
$annees = $db->query("SELECT * FROM anneescolaire");
// Vérifiez si une action est demandée
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['editCycle'])) {
        // Mise à jour d'un cycle
        $id = $_POST['id'];
        $cycle = $_POST['cycle'];

        $stmt = $db->prepare("UPDATE cycle SET cycle = ? WHERE idcycle = ?");
        $stmt->execute([$cycle, $id]);

        $successMsgCycle = "$cycle mise à jour avec succès.";
    }

    if (isset($_POST['saveCycle'])) {
        // Ajout d'un nouveau cycle
        $cycle = $_POST['cycle'];

        // Vérification des doublons
        $stmt = $db->prepare("SELECT COUNT(*) FROM cycle WHERE cycle = ?");
        $stmt->execute([$cycle]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $errorMsgCycle = "Le cycle '$cycle' existe déjà.";
        } else {
            $stmt = $db->prepare("INSERT INTO cycle (cycle) VALUES (?)");
            $stmt->execute([$cycle]);

            $successMsgCycle = "$cycle ajouté avec succès.";
        }
    }
}

// Traitement de la suppression
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $db->prepare("DELETE FROM cycle WHERE idcycle = ?");
    $stmt->execute([$id]);

    $successMsgCycle = "Cycle supprimé avec succès.";
}

$cycles = $db->query("SELECT * FROM cycle");
?>

<div class="">
    <div class="card" style="border:2px solid #0d6efd">
        <div class="card-header d-flex bg-primary" style="justify-content:center;" id="filtreON">
            <h5 class="text-white">Créer cycle</h5>
        </div>
        <?php if (isset($successMsgCycle)) { ?>
            <div class="alert alert-success"><strong><?php echo $successMsgCycle; ?></strong></div>
        <?php } ?>
        <?php if (isset($errorMsgCycle)) { ?>
            <div class="alert alert-danger"><strong><?php echo $errorMsgCycle; ?></strong></div>
        <?php } ?>
    
    <div class="card-body">
        <form action="settings.php" method="POST"> 
            <div class="row">
                <label for="cycle">Nom du Cycle</label>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="cycle" name="cycle" required />
                </div>
            </div>
            <div class="card-action d-flex gap-5">
                <button type="submit" class="btn btn-success" style="width:150px;" name="saveCycle">Enregistrer ►</button>
            </div>
        </form>

        <div style="box-shadow:2px 2px 2px grey">
            <div style="text-decoration:overline">
                <center>
                    <strong>APPUYER POUR MODIFIER OU SUPPRIMER</strong>
                </center>
            </div><br>

            <div class="row">
                <?php while ($cycle = $cycles->fetch()) { 
                    $libelle = $cycle['cycle']; 
                    $id = $cycle['idcycle'];
                ?>
                    <div class="col-md-3 col-xs-4 mb-3">
                        <span class="btnModal btn btn-secondary m-1" data-bs-toggle="modal" data-bs-target="#modalcycle-<?= $id ?>" data-id="<?= $id ?>">
                            <i class="fas fa-ok text-light" style="color:blue"><?= $libelle ?></i>
                        </span>
                    </div>

                    <div class="modal fade" id="modalcycle-<?= $id ?>" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header bg-secondary">
                                    <h5 class="modal-title">Modifier le Cycle</h5>
                                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="POST" id="editCycleForm-<?= $id ?>">
                                        <input type="hidden" name="id" value="<?= $id ?>">
                                        <label for="cycle-<?= $id ?>">Nom du Cycle</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" id="cycle-<?= $id ?>" name="cycle" value="<?= $libelle ?>" />
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" form="editCycleForm-<?= $id ?>" name="editCycle" class="btn btn-success">Valider</button>
                                    <button type="button" class="btn btn-danger" onclick="deleteCycle(<?= $id ?>)">Supprimer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div> 
    </div> 
</div>

<!-- Définir l'année en cours -->
<div class="">
    <div class="card" style="border:2px solid #0d6efd">
        <div class="card-header d-flex bg-primary" style="justify-content:center;" id="filtreON">
            <h5 class="text-white">Définir l'année actuelle</h5>
        </div>
        <div class="card-body">
            <div class="card-header">
                <span type="button" name="see" data-id="annee" class="btnModal btn btn-primary">
                    <i class="fas fa-ok text-light" data-bs-toggle="modal" data-bs-target="#annee" style="color:blue">Définir l'année actuelle</i>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour définir l'année en cours -->
<div class="modal fade" id="annee" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="exampleModalCenteredScrollableTitle">Définir l'année en cours</h5>
                <button type="button" class="btn-close text-danger" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="bodymodal">
                <form action="modules/refreshY.php" method="post" class="d-flex gap-3">
                    <select name="currentYear" id="currentYear" class="form-control">
                        <option value="">Choisir --</option>
                        <?php foreach($annees as $annee): ?>
                            <option value="<?= $annee['IdAnneeScolaire'] ?>"><?= $annee['libelle'] ?></option>
                        <?php endforeach ?>
                    </select>
                    <button type="submit" class="btn btn-success" name="okYear">OK</button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div> 

<script>
function deleteCycle(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce cycle ?')) {
        window.location.href = 'settings.php?action=delete&id=' + id;
    }
}
</script>
