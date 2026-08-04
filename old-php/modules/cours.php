<?php
// Récupération des données nécessaires
$idY = $_SESSION['currentY_ID_SETTINGS'];
$niveaux = $db->query("SELECT * FROM niveaux");
$cours = $db->query("SELECT * FROM cours");
$lecon = $db->query("SELECT Code, libellecours, coef FROM lecon 
                     LEFT JOIN niveaux ON lecon.id_niveau = niveaux.IdNiveau 
                     LEFT JOIN cours ON lecon.idcours = cours.idcours");

// Traitement de l'ajout d'un cours
if (isset($_POST['submit_course'])) {
    $libellecours = $_POST['libellecours'];

    // Vérification si le cours existe déjà
    $query = $db->prepare("SELECT * FROM cours WHERE libellecours = ?");
    $query->execute([$libellecours]);

    if ($query->rowCount() == 0) {
        // Si le cours n'existe pas, on l'ajoute
        $insert = $db->prepare("INSERT INTO cours (libellecours) VALUES (?)");
        $insert->execute([$libellecours]);
    } else {
        // Si le cours existe déjà
        echo "<script>alert('Ce cours existe déjà !');</script>";
    }
}

// Traitement de la mise à jour d'un cours
if (isset($_POST['edit_course'])) {
    $id = $_POST['edit_course'];
    $query = $db->prepare("SELECT * FROM cours WHERE idcours = ?");
    $query->execute([$id]);
    $course = $query->fetch(PDO::FETCH_ASSOC);

    if ($course) {
        $newLibelle = $_POST['edit_libelle'];
        $update = $db->prepare("UPDATE cours SET libellecours = ? WHERE idcours = ?");
        $update->execute([$newLibelle, $id]);

        echo "<script>alert('Le cours a été mis à jour avec succès.'); window.location.href='';</script>";
    }
}

// Traitement de la suppression d'un cours
if (isset($_POST['delete_course'])) {
    $id = $_POST['delete_course'];
    $delete = $db->prepare("DELETE FROM cours WHERE idcours = ?");
    $delete->execute([$id]);

    echo "<script>alert('Le cours a été supprimé avec succès.'); window.location.href='';</script>";
}

// Traitement de l'ajout d'un cours à une classe
if (isset($_POST['LevelBtn'])) {
    $Level = $_POST['Level'];
    $LevelCourse = $_POST['LevelCourse'];
    $coef = $_POST['coef'];
    $insert = $db->prepare("INSERT IGNORE INTO lecon (id_niveau, idcours, coef) VALUES (?, ?, ?)");
    $insert->execute([$Level, $LevelCourse, $coef]);
    echo "<script>alert('Cours ajouté à la classe.'); window.location.href='';</script>";
}

$courses = $db->query("SELECT * FROM cours")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    body {
        font-family: Arial, sans-serif;
    }
    .course-form {
        max-width: 500px;
        margin: 20px auto;
        padding: 10px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="card col-12 col-md-12 mx-auto" style="border:2px solid #0d6efd">
    <div class="card-header bg-primary text-center text-white">
        <h2>GESTION DES COURS</h2>
    </div>
    <div class="card-body">
        <!-- Formulaire d'ajout de cours -->
        <div class="course-form">
            <h4 class="text-center mb-3">Ajouter un Cours</h4>
            <form action="" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" name="libellecours" placeholder="Nom du Cours" required>
                </div>
                <button type="submit" name="submit_course" class="btn btn-primary w-100">Enregistrer</button>
            </form>
        </div>

        <!-- Liste des Cours -->
        <div class="container mt-4">
            <h3 class="text-center mb-4">Liste des Cours</h3>
            <div class="row">
                <?php foreach ($courses as $course): ?>
                    <div class="col-12 col-md-3 mb-3">
                        <div class="course-item border p-2 d-flex justify-content-between align-items-center" style="background-color:#FFFFEF;">
                            <h5 class="m-0"><?= htmlspecialchars($course['libellecours']); ?></h5>
                            <div class="d-flex align-items-center">
                                <!-- Icône Modifier -->
                                <a href="#" data-bs-toggle="modal" data-bs-target="#editModal<?= $course['idcours']; ?>" class="me-3" title="Modifier">
                                    <i class="fas fa-edit text-primary"></i>
                                </a>
                                <!-- Formulaire de suppression -->
                                <form action="" method="POST" class="d-inline">
                                    <input type="hidden" name="delete_course" value="<?= $course['idcours']; ?>">
                                    <button type="submit" class="btn btn-link p-0" title="Supprimer">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal de modification -->
                    <div class="modal fade" id="editModal<?= $course['idcours']; ?>" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="courseModalLabel">Modifier Cours</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="POST">
                                        <input type="hidden" name="edit_course" value="<?= $course['idcours']; ?>">
                                        <div class="mb-3">
                                            <label for="edit-libelle" class="form-label">Nom du Cours</label>
                                            <input type="text" class="form-control" name="edit_libelle" value="<?= $course['libellecours']; ?>" required>
                                        </div>
                                        <button type="submit" class="btn btn-warning w-100">Modifier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Cours par Classe -->
        <div class="card col-12 mx-auto mt-5" style="border:2px solid #0d6efd;">
            <div class="card-header bg-primary text-center text-white">
                <h4>COURS PAR CLASSE</h4>
            </div>
            <form action="" method="POST">
                <div class="row m-2">
                    <div class="col-md-3">
                        <select name="Level" class="form-control" required>
                            <option value="">Choisir une classe </option>
                            <?php while ($niveau = $niveaux->fetch()): ?>
                                <option value="<?= $niveau['IdNiveau'] ?>"><?= $niveau['Code'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="LevelCourse" class="form-control" required>
                            <option value="">Choisir un cours </option>
                            <?php while ($cour = $cours->fetch()): ?>
                                <option value="<?= $cour['idcours'] ?>"><?= $cour['libellecours'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="coef" class="form-control" placeholder="Coefficient" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" name="LevelBtn" class="btn btn-success w-100">Ajouter</button>
                    </div>
                </div>
            </form>

            <!-- Tableau des Cours par Classe -->
            <div class="card-body table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="bg-primary text-light">Niveau</th>
                            <th class="bg-primary text-light">Cours</th>
                            <th class="bg-primary text-light">Coef</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($lecons = $lecon->fetch()): ?>
                            <tr>
                                <td class="fw-bold"><?= $lecons['Code'] ?></td>
                                <td><?= $lecons['libellecours'] ?></td>
                                <td><?= $lecons['coef'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
