<?php
// Inclure la connexion à la base de données et l'en-tête
require "header.php"; 
$headerMenu1 = "Personnaliser"; 
$headerMenu2 = "Informations";
require "headerMenu.php"; 

// Initialisation des variables et erreurs
$errors = [];
$successMessage = '';
// Récupérer les informations de l'établissement si elles existent
$query = "SELECT * FROM infos WHERE id = 7"; // Par exemple, l'id de l'établissement est 1, à adapter selon ta logique
$stmt = $db->prepare($query);
$stmt->execute();
$etablissement = $stmt->fetch(PDO::FETCH_ASSOC);

// Si des données sont trouvées, on les charge dans les champs
if ($etablissement) {
    $nom = $etablissement['nom'];
    $indicatif = $etablissement['indicatif'];
    $tel1 = $etablissement['tel1'];
    $tel2 = $etablissement['tel2'];
    $nameggla ='Groupe Génie Logiciel Afrique';
    $telggla = "97 72 54 07";
    $email = $etablissement['email'];
    $adresse = $etablissement['adresse'];
    $num_auto = $etablissement['num_auto'];
    $site = $etablissement['site'];
    $devise = $etablissement['devise'];
    $logo = $etablissement['logo'];
} else {
    // Si pas de données, les champs sont vides
    $nom = $indicatif = $tel1 = $tel2 = $nameggla = $telggla = $email = $adresse = $num_auto = $site = $devise = $logo = '';
}

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier si les clés existent dans $_POST, sinon assigner des valeurs vides
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $indicatif = isset($_POST['indicatif']) ? trim($_POST['indicatif']) : '';
    $tel1 = isset($_POST['tel1']) ? trim($_POST['tel1']) : '';
    $tel2 = isset($_POST['tel2']) ? trim($_POST['tel2']) : '';
    $nameggla = isset($_POST['nameggla']) ? $_POST['nameggla'] : 'Groupe Génie Logiciel Afrique';
    $telggla = isset($_POST['telggla']) ? $_POST['telggla'] : '97 72 54 07';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $adresse = isset($_POST['adresse']) ? trim($_POST['adresse']) : '';
    $num_auto = isset($_POST['num_auto']) ? trim($_POST['num_auto']) : '';
    $site = isset($_POST['site']) ? trim($_POST['site']) : '';
    $devise = isset($_POST['devise']) ? trim($_POST['devise']) : '';

    // Validation des champs
    if (strlen($nom) < 3) {
        $errors['nom'] = "Le nom de l'établissement doit contenir au moins 3 caractères.";
    }

    if (!preg_match("/^\+[0-9]{1,4}$/", $indicatif)) {
        $errors['indicatif'] = "L'indicatif doit être au format valide (+xxx). Exemple : +229, +33, ...";
    }

    if (!preg_match("/^[0-9]{8,}$/", $tel1)) {
        $errors['tel1'] = "Le téléphone 1 doit contenir au moins 8 chiffres.";
    }

    if (!preg_match("/^[0-9]{8,}$/", $tel2)) {
        $errors['tel2'] = "Le téléphone 2 doit contenir au moins 8 chiffres.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "L'email n'est pas valide. Veuillez entrer une adresse correcte.";
    }

    // Traitement de l'upload de l'image (Logo)
    $logoFile = null;
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $uploadDir = 'assets/img/';
        $uploadFile = $uploadDir . basename($_FILES['logo']['name']);
        $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowedTypes)) {
            $errors['logo'] = "Seuls les fichiers images (JPG, JPEG, PNG, GIF) sont autorisés.";
        } else {
            if (!move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
                $errors['logo'] = "Désolé, il y a eu une erreur lors du téléchargement de votre logo.";
            } else {
                $logoFile = basename($_FILES['logo']['name']);
            }
        }
    } elseif ($_FILES['logo']['error'] != 4) {
        $errors['logo'] = "Une erreur est survenue avec le fichier du logo.";
    } else {
        $logoFile = $logo; // Conserver l'ancien logo si aucun nouveau fichier n'est téléchargé
    }

    // Si aucune erreur, procéder à l'insertion ou mise à jour dans la base de données
    if (empty($errors)) {
        if ($etablissement) {
            // Mise à jour des données dans la base
            $query = "UPDATE infos SET 
                        nom = :nom, 
                        indicatif = :indicatif, 
                        tel1 = :tel1, 
                        tel2 = :tel2, 
                        nameggla = :nameggla, 
                        telggla = :telggla, 
                        email = :email, 
                        adresse = :adresse, 
                        num_auto = :num_auto, 
                        site = :site, 
                        devise = :devise, 
                        logo = :logo
                    WHERE id = 1";
            $stmt = $db->prepare($query);
            $stmt->execute([
                ':nom' => $nom,
                ':indicatif' => $indicatif,
                ':tel1' => $tel1,
                ':tel2' => $tel2,
                ':nameggla' => $nameggla,
                ':telggla' => $telggla,
                ':email' => $email,
                ':adresse' => $adresse,
                ':num_auto' => $num_auto,
                ':site' => $site,
                ':devise' => $devise,
                ':logo' => $logoFile
            ]);
            $successMessage = "Les informations ont été mises à jour avec succès.";
        } else {
            // Insertion des nouvelles données dans la base
            $query = "INSERT INTO infos (nom, indicatif, tel1, tel2, nameggla, telggla, email, adresse, num_auto, site, devise, logo) 
                      VALUES (:nom, :indicatif, :tel1, :tel2, :nameggla, :telggla, :email, :adresse, :num_auto, :site, :devise, :logo)";
            $stmt = $db->prepare($query);
            $stmt->execute([
                ':nom' => $nom,
                ':indicatif' => $indicatif,
                ':tel1' => $tel1,
                ':tel2' => $tel2,
                ':nameggla' => $nameggla,
                ':telggla' => $telggla,
                ':email' => $email,
                ':adresse' => $adresse,
                ':num_auto' => $num_auto,
                ':site' => $site,
                ':devise' => $devise,
                ':logo' => $logoFile
            ]);
            $successMessage = "Les informations ont été enregistrées avec succès.";
        }
    }
}
?>

















    





<div class="card col-12 col-md-11 mx-auto" style="border:2px solid #0d6efd">
    <div class="card-header d-flex bg-primary" style="justify-content:center;">
        <h2 class="text-white">Informations de l'Établissement</h2>
    </div>
    <div class="card-body">
        <!-- Affichage du message de succès -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success">
                <p><?php echo $successMessage; ?></p>
            </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form id="infoForm" action="" method="POST" enctype="multipart/form-data" class="p-3 m-3">
            <!-- Champ : Nom de l'Établissement -->
            <div class="mb-3">
                <label for="nom" class="form-label text-secondary">Nom de l'Établissement <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" id="nom" name="nom" placeholder="3 caractères minimum" value="<?php echo $nom; ?>" required>
                <?php if (isset($errors['nom'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['nom']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Champ : Indicatif -->
            <div class="mb-3">
                <label for="indicatif" class="form-label text-secondary">Indicatif</label>
                <input type="text" class="form-control <?php echo isset($errors['indicatif']) ? 'is-invalid' : ''; ?>" id="indicatif" name="indicatif" placeholder="Ex: +229, +33, +227 ..." value="<?php echo $indicatif; ?>" required>
                <?php if (isset($errors['indicatif'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['indicatif']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Champs : Téléphones -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tel1" class="form-label text-secondary">Téléphone 1</label>
                    <input type="text" class="form-control <?php echo isset($errors['tel1']) ? 'is-invalid' : ''; ?>" id="tel1" name="tel1" placeholder="Au moins 8 chiffres" value="<?php echo $tel1; ?>" required>
                    <?php if (isset($errors['tel1'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['tel1']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label for="tel2" class="form-label text-secondary">Téléphone 2</label>
                    <input type="text" class="form-control <?php echo isset($errors['tel2']) ? 'is-invalid' : ''; ?>" id="tel2" name="tel2" placeholder="Au moins 8 chiffres" value="<?php echo $tel2; ?>" required>
                    <?php if (isset($errors['tel2'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['tel2']; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Champ : Email -->
            <div class="mb-3">
                <label for="email" class="form-label text-secondary">Email</label>
                <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" placeholder="exemple@domaine.com" value="<?php echo $email; ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                <?php endif; ?>
            </div>

          <!-- Champ : Devise -->
          <div class="mb-3">
                <label for="num_auto" class="form-label text-secondary">Numero Autorisation</label>
                <input type="text" class="form-control <?php echo isset($errors['num_auto']) ? 'is-invalid' : ''; ?>" id="num_auto" name="num_auto" value="<?php echo $num_auto; ?>">
                <?php if (isset($errors['num_auto'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['num_auto']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Champ : Devise -->
            <div class="mb-3">
                <label for="devise" class="form-label text-secondary">Devise</label>
                <input type="text" class="form-control <?php echo isset($errors['devise']) ? 'is-invalid' : ''; ?>" id="devise" name="devise" value="<?php echo $devise; ?>">
                <?php if (isset($errors['devise'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['devise']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Champs : Logo et Site Web -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="logo" class="form-label text-secondary">Logo (Image)</label>
                    <input type="file" class="form-control <?php echo isset($errors['logo']) ? 'is-invalid' : ''; ?>" id="logo" name="logo" accept="image/*">
                    <?php if (isset($errors['logo'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['logo']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label for="site" class="form-label text-secondary">Site Web</label>
                    <input type="text" class="form-control" id="site" name="site" value="<?php echo $site; ?>">
                </div>
            </div>

            <!-- Bouton de soumission -->
            <div class="d-grid">
                <button type="submit" class="btn btn-success"><?php echo $etablissement ? "Mettre à jour" : "Envoyer"; ?></button>
            </div>
        </form>
    </div>
</div>



<?php require "footer.php"; ?>
