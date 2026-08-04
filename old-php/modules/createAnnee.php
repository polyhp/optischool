<?php
// Vérifiez si une action est demandée
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['editYear'])) {
        // Mise à jour d'une année scolaire
        $id = $_POST['id'];
        $debut = $_POST['debut'];
        $fin = $_POST['fin'];
        $libelle = date('Y', strtotime($debut)) . '-' . date('Y', strtotime($fin));

        $stmt = $db->prepare("UPDATE anneescolaire SET libelle = ?, DateDebut = ?, DateFin = ? WHERE IdAnneeScolaire = ?");
        $stmt->execute([$libelle, $debut, $fin, $id]);

        $successMsgAnnee = "$libelle mise à jour avec succès.";
    }
}

// Traitement de la suppression
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare("DELETE FROM anneescolaire WHERE IdAnneeScolaire = ?");
    $stmt->execute([$id]);
}

// Récupération des années scolaires
$annees = $db->query("SELECT * FROM anneescolaire");
?>

<div class="">
    <div class="card" style="border: 2px solid #0d6efd">
        <div class="card-header d-flex bg-primary justify-content-center" id="filtreON">
            <h5 class="text-white">Créer Année scolaire</h5>
        </div>
        <div class="card-body">
            <form action="settings.php" method="POST">
                <div class="row">
                    <div class="mb-3">
                        <label for="debut">Date de début</label>
                        <input type="date" class="form-control" id="debut" name="debut" required />
                    </div>
                    <div class="mb-3">
                        <label for="fin">Date de fin</label>
                        <input type="date" class="form-control" id="fin" name="fin" required />
                    </div>
                </div>
                <div class="d-flex gap-5">
                    <button type="submit" class="btn btn-success" style="width: 150px;" name="saveYear">Enregistrer ►</button>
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
                    <?php while ($annee = $annees->fetch()) {
                        $libelle = $annee['libelle'];
                        $id = $annee['IdAnneeScolaire']; ?>
                        <div class="col-md-3 col-xs-4 mb-3">
                            <span class="btnModal btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modal-<?= $id ?>" data-id="<?= $id ?>">
                                <i class="fas fa-ok text-light" style="color: blue"><?= $libelle ?></i>
                            </span>
                        </div>

                        <div class="modal fade" id="modal-<?= $id ?>" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header bg-secondary">
                                        <h5 class="modal-title">Modifier l'année scolaire</h5>
                                        <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="" method="POST" id="editYearForm-<?= $id ?>">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <div class="mb-3">
                                                <label for="debut-<?= $id ?>">Date de début</label>
                                                <input type="date" class="form-control" id="debut-<?= $id ?>" name="debut" value="<?= $annee['DateDebut'] ?>" />
                                            </div>
                                            <div class="mb-3">
                                                <label for="fin-<?= $id ?>">Date de fin</label>
                                                <input type="date" class="form-control" id="fin-<?= $id ?>" name="fin" value="<?= $annee['DateFin'] ?>" />
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" form="editYearForm-<?= $id ?>" name="editYear" class="btn btn-success">Valider</button>
                                        <button type="button" class="btn btn-danger" onclick="deleteYear(<?= $id ?>)">Supprimer</button>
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
function deleteYear(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette année scolaire ?')) {
        window.location.href = 'settings.php?action=delete&id=' + id;
    }
}
</script>
