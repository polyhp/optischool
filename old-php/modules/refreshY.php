<?php require "../bd.php";
if (isset($_POST['okYear']) && !empty($_POST['currentYear'])) {
    $currentYear = (int)$_POST['currentYear']; // Assurez-vous que c'est un entier
  
    // Vérifiez si un enregistrement existe
    $stmt = $db->prepare("SELECT * FROM settings LIMIT 1");
    $stmt->execute();
    $setting = $stmt->fetch();
  
    if ($setting) {
        // Si l'enregistrement existe, mettez-le à jour
        $updateStmt = $db->prepare("UPDATE settings SET currentY = :currentYear");
        $updateStmt->bindParam(':currentYear', $currentYear, PDO::PARAM_INT);
        $updateStmt->execute();
    } else {
        // Sinon, créez un nouvel enregistrement
        $insertStmt = $db->prepare("INSERT INTO settings (currentY) VALUES (:currentYear)");
        $insertStmt->bindParam(':currentYear', $currentYear, PDO::PARAM_INT);
        $insertStmt->execute();
    }
  }
  
header('location:../settings.php');

?>