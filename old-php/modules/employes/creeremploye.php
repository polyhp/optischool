<?php

// Initialisation des variables et erreurs
$errors = [];
$successMessage = '';


// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier si les clés existent dans $_POST, sinon assigner des valeurs vides
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
    $tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
    $sexe = isset($_POST['sexe']) ? trim($_POST['sexe']) : '';
    $type = isset($_POST['type']) ? trim($_POST['type']) : '';
    $adresse = isset($_POST['adresse']) ? $_POST['adresse'] : '';

        // Récupérer les informations de l'employé si il/elle existe
    $query = "SELECT * FROM employes WHERE nom = '$nom' AND prenom='$prenom' AND tel='$tel' LIMIT 1"; 
    $stmt = $db->prepare($query);
    $stmt->execute();
    $employe = $stmt->fetch(PDO::FETCH_ASSOC);


    // Validation des champs
    if (strlen($nom) < 3) {
        $errors['nom'] = "Le nom est trop court";
    }


    if (!preg_match("/^[0-9]{8,}$/", $tel)) {
        $errors['tel'] = "Le téléphone doit contenir au moins 8 chiffres.";
    }


    // Traitement de l'upload de l'image (photo)
    $photoFile = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $uploadDir = 'assets/img/';
        $uploadFile = $uploadDir . basename($_FILES['photo']['name']);
        $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowedTypes)) {
            $errors['photo'] = "Seuls les fichiers images (JPG, JPEG, PNG, GIF) sont autorisés.";
        } else {
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $uploadFile)) {
                $errors['photo'] = "Désolé, il y a eu une erreur lors du téléchargement de votre photo.";
            } else {
                $photoFile = basename($_FILES['photo']['name']);
            }
        }
    } elseif ($_FILES['photo']['error'] != 4) {
        $errors['photo'] = "Une erreur est survenue avec le fichier de la photo.";
    } else {
        $photo=$employe[0]['photo'];
        $photoFile = $photo; // Conserver l'ancien logo si aucun nouveau fichier n'est téléchargé
    }

    // Si aucune erreur, procéder à l'insertion ou mise à jour dans la base de données
    if (empty($errors)) {
        if ($employe) {
            $id=$employe[0]['idemploye'];
            // Mise à jour des données dans la base
            $query = "UPDATE employes SET 
                        nom = :nom, 
                        prenom = :prenom, 
                        tel = :tel, 
                        sexe = :sexe, 
                        adresse = :adresse, 
                        photo = :photo, 
                    WHERE id = '$id' ";
            $stmt = $db->prepare($query);
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':tel' => $tel,
                ':sexe' => $sexe,
                ':adresse' => $adresse,
                ':photo' => $photoFile,
            ]);
            $successMessage = "Les informations ont été mises à jour avec succès.";
        } else {
            // Insertion des nouvelles données dans la base
            $query = "INSERT INTO employes (nom, prenom, tel, sexe, adresse, idtypesemploye, photo) 
                      VALUES (:nom, :prenom, :tel, :sexe, :adresse, :idtypesemploye, :photo)";
            $stmt = $db->prepare($query);
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':tel' => $tel,
                ':sexe' => $sexe,
                ':adresse' => $adresse,
                ':idtypesemploye' => $type,
                ':photo' => $photoFile,
            ]);
            $successMessage = "Les informations ont été enregistrées avec succès.";
        }
    }
}


$typeemps=$db->query('SELECT * FROM typesemploye');
$emps=$db->query('SELECT nom,prenom,sexe,tel,adresse,photo,libelletypesemploye as type FROM employes JOIN typesemploye ON employes.idtypesemploye = typesemploye.idtypesemploye');

?>

















    





<div class="card col-12 col-md-12 mx-auto" style="border:2px solid #0d6efd">
    <div class="card-header d-flex bg-primary" style="justify-content:center;">
        <h2 class="text-white">AJOUTER UN EMPLOYE</h2>
    </div>
    <div class="card-body">
        <!-- Affichage du message de succès -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success">
                <p><?php echo $successMessage; ?></p>
            </div>
        <?php endif; ?>

        <form id="infoForm" action="" method="POST" enctype="multipart/form-data" class="p-3 m-3">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nom" class="form-label text-secondary">Nom</label>
                    <input type="text" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" id="nom" name="nom" placeholder="Au moins 8 chiffres" value="" required>
                    <?php if (isset($errors['nom'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['nom']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label for="prenom" class="form-label text-secondary">Prénom</label>
                    <input type="text" class="form-control <?php echo isset($errors['prenom']) ? 'is-invalid' : ''; ?>" id="prenom" name="prenom" placeholder="Au moins 8 chiffres" value="" required>
                    <?php if (isset($errors['prenom'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['prenom']; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3">
                <label for="tel" class="form-label text-secondary">Tel</label>
                <input type="tel" class="form-control <?php echo isset($errors['tel']) ? 'is-invalid' : ''; ?>" id="tel" name="tel" placeholder="Numero de elephone" value="" required>
                <?php if (isset($errors['tel'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['tel']; ?></div>
                <?php endif; ?>
            </div>

          <div class=" row mb-3">
                <div class="col-md-6">
                <label for="sexe" class="form-label text-secondary">Choisir sexe</label>
                  <select name="sexe" id="sexe" class="form-control">
                   <option value="">Selectionner</option>
                   <option value="M">MASCULIN</option>
                   <option value="F">FEMININ</option>
                  </select>
                </div>
                <div class="col-md-6">
                <label for="type" class="form-label text-secondary">Type d'employe</label>
                  <select name="type" id="type" class="form-control">
                   <option value="">Selectionner</option>
                   <?php while($typeemp=$typeemps->fetch()){ ?>
                   <option value="<?= $typeemp['idtypesemploye'] ?>"><?= $typeemp['libelletypesemploye'] ?></option>
                   <?php } ?>
                  </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="adresse" class="form-label text-secondary">Adresse</label>
                <input type="text" class="form-control" id="adresse" name="adresse">
                <?php if (isset($errors['adresse'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['adresse']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Champs : Logo et Site Web -->
            <div class="mb-3">
                <label for="photo" class="form-label text-secondary">Photo</label>
                <input type="file" class="form-control <?php echo isset($errors['logo']) ? 'is-invalid' : ''; ?>" id="photo" name="photo" accept="image/*">
                <?php if (isset($errors['logo'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['photo']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Bouton de soumission -->
            <div class="d-grid">
                <button type="submit" class="btn btn-success">Ajouter</button>
            </div>
        </form>
    </div>

 <center>
        <div class="container mt-5">                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
            <h3 class="text-center mb-1">Liste des empoyes</h3>
            <div class="row table-responsive">
                <table class="custom-table">
                  <thead>
                    <th>PHOTO</th>
                    <th class="header-cell">NOM</th>
                    <th class="header-cell">PRENOM</th>
                    <th class="header-cell">FONCTION</th>
                    <th class="header-cell">SEXE</th>
                    <th class="header-cell">TEL</th>
                    <th class="header-cell">ADRESSE</th>
                    <th class="header-cell">ACTIONS</th>
                  </thead>
                  <tbody>
                   <?php foreach ($emps as $emp): ?>
                     <tr class="student-row">
                        <td class="lesson-row"><img src="assets/img/<?= $emp['photo'] ?>" width="50px" height="50px" alt=""></td>                     
                        <td class="lesson-row"><?= $emp['nom'] ?></td>
                        <td class="lesson-row"><?= $emp['prenom'] ?></td>
                        <td class="lesson-row"><?= $emp['type'] ?></td>
                        <td class="lesson-row"><?= $emp['sexe'] ?></td>
                        <td class="lesson-row"><?= $emp['tel'] ?></td>
                        <td class="lesson-row"><?= $emp['adresse'] ?></td>
                        <th>
                         
                        </th>
                     </tr>
                   <?php endforeach; ?>
                  </tbody>
                </table>
            </div>
        </div>
        </center>


<?php require "footer.php"; ?>
