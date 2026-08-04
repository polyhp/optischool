<?php
// Vérifiez si une action est demandée
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Traitement de la mise à jour d'une sous-classe
    if (isset($_POST['editClasse'])) {
        $id = $_POST['id'];
        $LibelleClasse = $_POST['LibelleClasse'];
        $niveau = $_POST['niveau'];

        $stmt = $db->prepare("UPDATE classes SET LibelleClasse = ?, IdNiveau = ? WHERE IdClasse = ?");
        $stmt->execute([$LibelleClasse, $niveau, $id]);

        $successMsgClasse = "Sous-classe $LibelleClasse mise à jour avec succès.";
    }

    // Traitement de la création d'une sous-classe
    if (isset($_POST['saveClasse'])) {
        $LibelleClasse = $_POST['LibelleClasse'];
        $niveau = $_POST['niveau'];

        // Vérification des doublons
        $stmt = $db->prepare("SELECT COUNT(*) FROM classes WHERE LibelleClasse = ? AND IdNiveau = ?");
        $stmt->execute([$LibelleClasse, $niveau]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $errorMsgClasse = "'$LibelleClasse' existe déjà.";
        } else {
            $stmt = $db->prepare("INSERT INTO classes (LibelleClasse, IdNiveau) VALUES (?, ?)");
            $stmt->execute([$LibelleClasse, $niveau]);
            $successMsgClasse = "Sous-classe $LibelleClasse créée avec succès.";
        }
    }
}

// Traitement de la suppression
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare("DELETE FROM classes WHERE IdClasse = ?");
    $stmt->execute([$id]);
}

// Récupération des sous-classes et niveaux
$sousClasses = $db->query("SELECT IdClasse, LibelleClasse, Code as Libelle FROM classes LEFT JOIN niveaux ON classes.IdNiveau = niveaux.IdNiveau");
$niveaux = $db->query("SELECT * FROM niveaux");
?>

<div class="">
    <div class="card" style="border:2px solid #0d6efd">
        <div class="card-header d-flex bg-primary" style="justify-content:center;" id="filtreON">
            <h5 class="text-white">Créer Sous Classe</h5>
        </div>
        <?php if (isset($successMsgClasse)) { ?>
            <div class="alert alert-success"><strong><?php echo $successMsgClasse; ?></strong></div>
        <?php } ?>
        <?php if (isset($errorMsgClasse)) { ?>
            <div class="alert alert-danger"><strong><?php echo $errorMsgClasse; ?></strong></div>
        <?php } ?>

        <div class="card-body">
            <form action="settings.php" method="POST">
                <div class="row">
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="basic-addon3">Libelle</span>
                        <input type="text" class="form-control" placeholder="Exemple : CP-A" name="LibelleClasse" required aria-describedby="basic-addon3" />
                    </div>     
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="basic-addon3">Classe</span>
                        <select name="niveau" class="form-control" required>
                            <option value="">-- Choisir classe --</option>
                            <?php while ($niveau = $niveaux->fetch()) { ?>
                                <option value="<?= $niveau['IdNiveau'] ?>"><?= $niveau['Code'] ?></option>
                            <?php } ?>
                        </select>                  
                    </div>
                    <div class="card-action d-flex gap-5">
                        <button type="submit" class="btn btn-success" style="width:150px;" name="saveClasse">Enregistrer ►</button>
                    </div>
                </div>
            </form>

            <div style="box-shadow:2px 2px 2px grey">
                <div style="text-decoration:overline">
                    <center>
                        <strong>APPUYER POUR MODIFIER OU SUPPRIMER</strong>
                    </center>
                </div><br>

                <div class="row">
                    <?php while ($sousClasse = $sousClasses->fetch()) {
                        $LibelleClasse = $sousClasse['LibelleClasse'];
                        $id = $sousClasse['IdClasse'];
                    ?>
                        <div class="col-md-3 mb-3">
                            <span class="btnModal btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalclasse-<?= $id ?>" data-id="<?= $id ?>">
                                <i class="fas fa-ok text-light" style="color:blue"><?= $LibelleClasse ?></i>
                            </span>
                        </div>

                        <div class="modal fade" id="modalclasse-<?= $id ?>" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header bg-secondary">
                                        <h5 class="modal-title">Modifier la sous-classe</h5>
                                        <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="" method="POST" id="editClasseForm-<?= $id ?>">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <label for="libelle-<?= $id ?>">Libelle</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="libelle-<?= $id ?>" name="LibelleClasse" value="<?= $sousClasse['LibelleClasse'] ?>" required />
                                            </div>
                                            <label for="niveau-<?= $id ?>">Classe : <?= $sousClasse['Libelle'] ?></label>
                                            <div class="input-group mb-3">
                                                <select name="niveau" id="niveau-<?= $id ?>" class="form-control" required>
                                                    <?php
                                                    // Fetch niveaux again for the select dropdown
                                                    $niveaux = $db->query("SELECT * FROM niveaux");
                                                    while ($niveau = $niveaux->fetch()) {
                                                        // $selected = $sousClasse['IdNiveau'] == $niveau['IdNiveau'] ? 'selected' : '';
                                                        echo "<option value=\"{$niveau['IdNiveau']}\">{$niveau['Code']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" form="editClasseForm-<?= $id ?>" name="editClasse" class="btn btn-success">Valider</button>
                                        <button type="button" class="btn btn-danger" onclick="deleteClasse(<?= $id ?>)">Supprimer</button>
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
function deleteClasse(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette sous-classe ?')) {
        window.location.href = 'settings.php?action=delete&id=' + id;
    }
}
</script>
