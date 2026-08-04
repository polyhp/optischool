<?php
//*************************************************************************************************************************************** */
// On vérifie la méthode de requête POST pour éviter la double soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Traitement de la mise à jour d'un niveau
    if (isset($_POST['editLevel'])) {
        $id = $_POST['id'];
        $code = $_POST['code'];
        $libelle = $_POST['Libelle'];
        $cycle = $_POST['cycle'];

        $stmt = $db->prepare("UPDATE niveaux SET code = ?, Libelle = ?, idcycle = ? WHERE idniveau = ?");
        $stmt->execute([$code, $libelle, $cycle, $id]);

        $successMsgLevel = "Classe $libelle mise à jour avec succès.";
    }

    // Traitement de la création d'un niveau
    if (isset($_POST['saveLevel'])) {
        $availableYear = $db->query("SELECT currentY FROM settings");
        if ($availableYear->rowCount() > 0) {
            $code = $_POST['code'];
            $libelle = $_POST['Libelle'];
            $cycle = $_POST['cycle'];
            $exist = $db->query("SELECT Code FROM niveaux WHERE Code = '$code'");
            if ($exist->rowCount() <= 0) {
                $stmt = $db->prepare("INSERT INTO niveaux (code, Libelle, idcycle) VALUES (?, ?, ?)");
                $stmt->execute([$code, $libelle, $cycle]);
                $successMsgLevel = "Classe $code créée avec succès.";
            } else {
                $successMsgLevel = "<span class='text-danger'>Existe déjà</span>";
            }
        } else {
            $successMsgLevel = "<span class='text-danger'>Année courante inexistante</span>";
        }
    }
}

// Traitement de la suppression
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare("DELETE FROM niveaux WHERE idniveau = ?");
    $stmt->execute([$id]);  
}
//*************************************************************************************************************************************** */
$niveaux = $db->query("SELECT * FROM niveaux");
$cycles = $db->query("SELECT * FROM cycle");
?>

<div class="">
    <div class="card" style="border: 2px solid #0d6efd">
        <div class="card-header d-flex bg-primary justify-content-center" id="filtreON">
            <h5 class="text-white">Créer Classe</h5>
        </div>
        <?php if (isset($successMsgLevel)) { ?>
            <div class="alert alert-success"><strong><?php echo $successMsgLevel; ?></strong></div>
        <?php } ?>
        
        <div class="card-body">
            <form action="settings.php" method="POST">
                <div class="row">
                    <div class="input-group mb-3">
                        <span class="input-group-text">Code</span>
                        <input type="text" class="form-control" placeholder="Exemple : CP" name="code" required />
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Libelle</span>
                        <input type="text" class="form-control" placeholder="Exemple : Cours Préparatoire" name="Libelle" required />
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Cycle</span>
                        <select name="cycle" class="form-control" required>
                            <option value="">-- Choisir cycle --</option>
                            <?php while ($cycle = $cycles->fetch()) { ?>
                                <option value="<?= $cycle['idcycle'] ?>"><?= $cycle['cycle'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-5">
                    <button type="submit" class="btn btn-success" style="width: 150px;" name="saveLevel">Enregistrer ►</button>
                </div>
            </form>
            
            <div style="box-shadow: 2px 2px 2px grey" class="mt-3">
                <div style="text-decoration: overline">
                    <center>
                        <strong>APPUYER POUR MODIFIER OU SUPPRIMER</strong>
                    </center>
                </div>
                <br>

                <div class="row">
                    <?php while ($niveau = $niveaux->fetch()) {
                        $libelle = $niveau['Code'];
                        $id = $niveau['IdNiveau']; ?>
                        <div class="col-md-3 mb-3">
                            <span class="btnModal btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalniveaux-<?= $id ?>" data-id="<?= $id ?>">
                                <i class="fas fa-ok text-light" style="color: blue"><?= $libelle ?></i>
                            </span>
                        </div>

                        <div class="modal fade" id="modalniveaux-<?= $id ?>" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header bg-secondary">
                                        <h5 class="modal-title">Modifier le niveau</h5>
                                        <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="" method="POST" id="editLevelForm-<?= $id ?>">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <div class="mb-3">
                                                <label for="code-<?= $id ?>">Code</label>
                                                <input type="text" class="form-control" id="code-<?= $id ?>" name="code" value="<?= $niveau['Code'] ?>" required />
                                            </div>
                                            <div class="mb-3">
                                                <label for="libelle-<?= $id ?>">Libelle</label>
                                                <input type="text" class="form-control" id="libelle-<?= $id ?>" name="Libelle" value="<?= $niveau['Libelle'] ?>" required />
                                            </div>
                                            <div class="mb-3">
                                                <label for="cycle-<?= $id ?>">Cycle</label>
                                                <select name="cycle" id="cycle-<?= $id ?>" class="form-control" required>
                                                    <?php
                                                    // Requête pour les cycles
                                                    $cycles = $db->query("SELECT * FROM cycle");
                                                    while ($cycle = $cycles->fetch()) {
                                                        $selected = $niveau['idcycle'] == $cycle['idcycle'] ? 'selected' : '';
                                                        echo "<option value=\"{$cycle['idcycle']}\" $selected>{$cycle['cycle']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" form="editLevelForm-<?= $id ?>" name="editLevel" class="btn btn-success">Valider</button>
                                        <button type="button" class="btn btn-danger" onclick="deleteLevel(<?= $id ?>)">Supprimer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteLevel(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce niveau ?')) {
        window.location.href = 'settings.php?action=delete&id=' + id;
    }
}
</script>
