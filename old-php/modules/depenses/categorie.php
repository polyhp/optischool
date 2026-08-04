<?php
// Récupération des données nécessaires
$idY = $_SESSION['currentY_ID_SETTINGS'];
$typesdepenses = $db->query("SELECT * FROM typesdepense");

// Traitement de l'ajout d'un cours
if (isset($_POST['submit_categ'])) {
    $libellecateg = $_POST['libellecateg'];

    // Vérification si le cours existe déjà
    $query = $db->prepare("SELECT * FROM typesdepense WHERE libelletypedepense = ?");
    $query->execute([$libellecateg]);

    if ($query->rowCount() == 0) {
        // Si le cours n'existe pas, on l'ajoute
        $insert = $db->prepare("INSERT INTO typesdepense (libelletypedepense) VALUES (?)");
        $insert->execute([$libellecateg]);
    } else {
        // Si le cours existe déjà
        echo "<script>alert('Cette categorie existe déjà !');</script>";
    }
}

// Traitement de la mise à jour d'un cours
if (isset($_POST['edit_categ'])) {
    $id = $_POST['edit_categ'];
    $query = $db->prepare("SELECT * FROM typesdepense WHERE idtypedepense = ?");
    $query->execute([$id]);
    $categ = $query->fetch(PDO::FETCH_ASSOC);

    if ($categ) {
        $newLibelle = $_POST['edit_libelle'];
        $update = $db->prepare("UPDATE typesdepense SET libelletypedepense = ? WHERE idtypedepense = ?");
        $update->execute([$newLibelle, $id]);

        echo "<script>alert('Mis à jour avec succès.'); window.location.href='';</script>";
    }
}

// Traitement de la suppression d'un cours
if (isset($_POST['delete_course'])) {
    $id = $_POST['delete_course'];
    $delete = $db->prepare("DELETE FROM typesdepense WHERE idtypedepense = ?");
    $delete->execute([$id]);

    echo "<script>alert('Le cours a été supprimé avec succès.'); window.location.href='';</script>";
}

$categ = $db->query("SELECT * FROM typesdepense")->fetchAll(PDO::FETCH_ASSOC);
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
        <h2>CATEGORIE DEPENSES</h2>
    </div>
    <div class="card-body">
        <!-- Formulaire d'ajout de categorie -->
        <div class="course-form">
            <h4 class="text-center mb-3">Ajouter une categorie de dépense</h4>
            <form action="" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" name="libellecateg" placeholder="Libelle . . ." required>
                </div>
                <button type="submit" name="submit_categ" class="btn btn-primary w-100">Enregistrer</button>
            </form>
        </div>

        <!-- Liste des Categorie -->
        <div class="container mt-4">
            <h3 class="text-center mb-4">Liste des Catégories</h3>
            <div class="row">
                <?php foreach ($categ as $categg): ?>
                    <div class="col-12 col-md-3 mb-3">
                        <div class="course-item border p-2 d-flex justify-content-between align-items-center" style="background-color:#FFFFEF;">
                            <h5 class="m-0"><?= htmlspecialchars($categg['libelletypedepense']); ?></h5>
                            <div class="d-flex align-items-center">
                                <!-- Icône Modifier -->
                                <a href="#" data-bs-toggle="modal" data-bs-target="#editModal<?= $categg['idtypedepense']; ?>" class="me-3" title="Modifier">
                                    <i class="fas fa-edit text-primary"></i>
                                </a>
                                <!-- Formulaire de suppression -->
                                <form action="" method="POST" class="d-inline">
                                    <input type="hidden" name="delete_course" value="<?= $categg['idtypedepense']; ?>">
                                    <button type="submit" class="btn btn-link p-0" title="Supprimer">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal de modification -->
                    <div class="modal fade" id="editModal<?= $categ['idtypedepense']; ?>" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="courseModalLabel">Modifier Cours</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="POST">
                                        <input type="hidden" name="edit_course" value="<?= $categ['idtypedepense']; ?>">
                                        <div class="mb-3">
                                            <label for="edit-libelle" class="form-label">Nom du Cours</label>
                                            <input type="text" class="form-control" name="edit_libelle" value="<?= $categ['libelletypedepense']; ?>" required>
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

    </div>
</div>
