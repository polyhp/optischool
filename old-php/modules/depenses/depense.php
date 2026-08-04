<?php
// Récupération des données nécessaires
$idY = $_SESSION['currentY_ID_SETTINGS'];
$typesdepenses = $db->query("SELECT * FROM typesdepense");
$direction = $db->query("SELECT * FROM direction");


// Traitement de l'ajout d'un cours
if (isset($_POST['submit_categ'])) {
    $libelledepense = $_POST['libelledepense'];
    $direction = $_POST['direction'];
    $typedepense = $_POST['typedepense'];   
    $montant = $_POST['montant']; 
    $concerne = $_POST['concerne'];                     

        $insert = $db->prepare("INSERT INTO depenses (iddirection,idtypedepense,libelledepense,AnneeScolaire,concerne) VALUES (?,?,?,?,?)");
        $insert->execute([$direction,$typedepense,$libelledepense,$idY,$concerne]);
        echo "<script>alert('Depense enregistrée avec succès.'); window.location.href='';</script>";        
    } else {
        // Si le cours existe déjà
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
$deps = $db->query("SELECT libelledepense,concerne,libelledirection,libelletypedepense 
FROM depenses JOIN direction ON depenses.iddirection= direction.iddirection JOIN
typesdepense ON depenses.idtypedepense=typeSdepense.idtypedepense");   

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
        <h2>DEPENSES</h2>
    </div>
    <div class="card-body">
        <!-- Formulaire d'ajout de cours -->
        <div class="course-form">
            <h4 class="text-center mb-3">Ajouter une dépense</h4>
            <form action="" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" name="libelledepense" placeholder="Libelle . . ." required>
                </div>
                <div class="d-flex gap-3 justify-content-center">
                <div class="mb-3">
                    <select name="typedepense" id="typedepense" class="form-control">
                        <option value="">Choisir type de dépense</option>
                        <?php while($typesdepense=$typesdepenses->fetch()){ ?>
                            <option value="<?= $typesdepense['idtypedepense'] ?>"><?= $typesdepense['libelletypedepense'] ?></option>                        
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <select name="direction" id="direction" class="form-control">
                        <option value="">Choisir une direction</option>
                        <?php while($directions=$direction->fetch()){ ?>
                            <option value="<?= $directions['iddirection'] ?>"><?= $directions['libelledirection'] ?></option>                        
                        <?php } ?>
                    </select>
                </div>
                </div>
                <div class="d-flex gap-3 justify-content-center">
                <div class="mb-3">
                    <input type="number" placeholder="Entrer le Montant" class="form-control" name="montant">
                </div>
                <div class="mb-3">
                    <select name="concerne" id="concerne" class="form-control">
                    <option value="">Selectionner un concerné(e)</option>
                     <option value="apprenant">Apprenant (s)</option>
                     <option value="apprenant">Employe</option>
                     <option value="apprenant">Direction</option>                     
                    </select>
                </div>
                </div>
                <button type="submit" name="submit_categ" class="btn btn-primary w-100">Enregistrer</button>
            </form>
        </div>

        <!-- Liste des Cours -->
        <center>
        <div class="container mt-5">                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
            <h3 class="text-center mb-1">Liste des dépenses</h3>
            <div class="row table-responsive">
                <table class="custom-table">
                  <thead>
                    <th class="header-cell">Libelle</th>
                    <th class="header-cell">Type</th>
                    <th class="header-cell">Direction</th>
                    <th class="header-cell">A l'endroit de</th>
                  </thead>
                  <tbody>
                   <?php foreach ($deps as $dep): ?>
                     <tr class="student-row">
                        <td class="lesson-row"><?= $dep['libelledepense'] ?></td>
                        <td class="lesson-row"><?= $dep['libelledirection'] ?></td>
                        <td class="lesson-row"><?= $dep['libelletypedepense'] ?></td>
                        <td class="lesson-row"><?= $dep['concerne'] ?></td>
                     </tr>
                   <?php endforeach; ?>
                  </tbody>
                </table>
            </div>
        </div>
        </center>

    </div>
</div>
