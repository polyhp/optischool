<?php
// Récupération des données nécessaires
$idY = $_SESSION['currentY_ID_SETTINGS'];

// Traitement de l'ajout d'un cours
if (isset($_POST['submit_categ'])) {
    $libelleemp = $_POST['libelleemp'];
        $insert = $db->prepare("INSERT INTO typesemploye (libelletypesemploye) VALUES (?)");
        $insert->execute([$libelleemp]);
        echo "<script>alert('Enregistrée avec succès.'); window.location.href='';</script>";        
    } else {
        echo "<script>alert('Une erreur s'est produite);</script>";
    }

/*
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
*/
$typesEmp = $db->query("SELECT * FROM typesemploye");   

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
        <h2>EMPLOYE</h2>
    </div>
    <div class="card-body">
        <!-- Formulaire d'ajout de cours -->
        <div class="course-form">
            <h4 class="text-center mb-3">Type EMPLOYE</h4>
            <form action="" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" name="libelleemp" placeholder="Libelle . . ." required>
                </div>
                <button type="submit" name="submit_categ" class="btn btn-primary w-100">Enregistrer</button>
            </form>
        </div>

        <!-- Liste des Cours -->
        <center>
        <div class="container mt-2 w-50">                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
            <div class="row table-responsive">
                <table class="custom-table">
                  <thead>
                    <th class="header-cell">Libelle</th>
                    <th class="header-cell">Action</th>
                  </thead>
                  <tbody>
                   <?php foreach ($typesEmp as $typeEmp): ?>
                     <tr class="student-row">
                        <td class="lesson-row"><?= $typeEmp['libelletypesemploye'] ?></td>
                        <td class="lesson-row">
                         
                        </td>
                     </tr>
                   <?php endforeach; ?>
                  </tbody>
                </table>
            </div>
        </div>
        </center>

    </div>
</div>
