<?php require_once "../../bd.php";
$idY=$_SESSION['currentY_ID_SETTINGS'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['apprenant']) && !empty($_POST['apprenant'])) {
        $apprenantId = $_POST['apprenant'];
        
        // Update the SQL query to set DateAbandon to the current date
        $sql = "UPDATE inscription SET Etat = 'abandon', DateAbandon = NOW() WHERE IdInscription = ? AND AnneeScolaire = '$idY' ";
        $stmt = $db->prepare($sql);
        
        // Execute the statement with the apprenant ID
        if ($stmt->execute([$apprenantId])) {
            // Optionally, you can add a success message or redirect
           // header('location:../../creerApprenant.php');
        } else {
            // Handle potential errors
            echo "Une erreur est survenue lors de la mise à jour.";
        }
    } else {
        echo "Veuillez aller sélectionner un apprenant.";
    }
}
?>
