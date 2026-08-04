<?php
// Inclure la connexion à la base de données
require "../../bd.php";

// Démarrer la session
session_start();

// Initialiser les variables d'erreur
$errors = [];

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire et nettoyer
    $nom = trim($_POST['nom']);
    $indicatif = trim($_POST['indicatif']);
    $tel1 = trim($_POST['tel1']);
    $tel2 = trim($_POST['tel2']);
    $nameggla = $_POST['nameggla'];
    $telggla = $_POST['telggla'];
    $email = trim($_POST['email']);
    $adresse = trim($_POST['adresse']);
    $num_auto = trim($_POST['num_auto']);
    $site = trim($_POST['site']);
    $devise = trim($_POST['devise']); 
    
    // Validation des champs
    if (strlen($nom) < 3) {
        $errors[] = "Le nom de l'établissement doit contenir au moins 3 caractères.";
    }

    // Validation de l'indicatif (+229, +33, ...)
    if (!preg_match("/^\+[0-9]{1,4}$/", $indicatif)) {
        $errors[] = "L'indicatif doit être au format valide (+xxx). Exemple : +229, +33, ...";
    }

    // Validation des téléphones (au moins 8 chiffres)
    if (!preg_match("/^[0-9]{8,}$/", $tel1)) {
        $errors[] = "Le téléphone 1 doit contenir au moins 8 chiffres.";
    }
    if (!preg_match("/^[0-9]{8,}$/", $tel2)) {
        $errors[] = "Le téléphone 2 doit contenir au moins 8 chiffres.";
    }

    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide. Veuillez entrer une adresse correcte.";
    }

    // Traitement de l'upload de l'image (Logo)
    $logo = null;
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        // Vérifier si le fichier est une image et déplacer l'image dans le dossier img
        $uploadDir = '../../assets/img/'; // Dossier de destination pour les images
        $uploadFile = $uploadDir . basename($_FILES['logo']['name']);
        
        // Vérifier si le fichier est une image valide
        $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($imageFileType, $allowedTypes)) {
            $errors[] = "Seuls les fichiers images (JPG, JPEG, PNG, GIF) sont autorisés.";
        } else {
            if (!move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
                $errors[] = "Désolé, il y a eu une erreur lors du téléchargement de votre logo.";
            } else {
                // L'image a été téléchargée avec succès, on garde le nom du fichier
                $logo = basename($_FILES['logo']['name']);
            }
        }
    } elseif ($_FILES['logo']['error'] != 4) {
        // Si une erreur autre que "pas de fichier" a eu lieu
        $errors[] = "Une erreur est survenue avec le fichier du logo.";
    }

    // Si aucune erreur, procéder à l'insertion dans la base de données
    if (empty($errors)) {
        // Préparer la requête SQL pour insérer les données dans la base de données
        $sql = "INSERT INTO infos (nom, indicatif, tel1, tel2, nameggla, telggla, email, adresse, num_autor, logo, site, devise)
                VALUES (:nom, :indicatif, :tel1, :tel2, :nameggla, :telggla, :email, :adresse, :num_autor, :logo, :site, :devise)";
        
        // Préparer la requête
        $stmt = $db->prepare($sql);
        
        // Lier les paramètres à la requête
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':indicatif', $indicatif);
        $stmt->bindParam(':tel1', $tel1);
        $stmt->bindParam(':tel2', $tel2);
        $stmt->bindParam(':nameggla', $nameggla);
        $stmt->bindParam(':telggla', $telggla);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':adresse', $adresse);
        $stmt->bindParam(':num_autor', $num_auto);
        $stmt->bindParam(':logo', $logo); // Nom du fichier du logo ou null si aucun logo
        $stmt->bindParam(':site', $site);
        $stmt->bindParam(':devise', $devise);
        
        // Exécuter la requête
        if ($stmt->execute()) {
            // Si la requête est réussie, rediriger l'utilisateur
            $_SESSION['success'] = "Les informations ont été enregistrées avec succès.";
            header("Location: ../../perso.php");
            exit;
        } else {
            // En cas d'erreur d'insertion
            $_SESSION['errors'] = ["Erreur lors de l'enregistrement des données."];
            header("Location: ../../perso.php");
            exit;
        }
    } else {
        // Si des erreurs sont présentes, les stocker dans la session et rediriger
        $_SESSION['errors'] = $errors;
        header("Location: ../../perso.php");
        exit;
    }
} else {
    // Si la méthode de la requête n'est pas POST
    echo "Accès direct interdit.";
}
?>
