<?php error_reporting(0); require "header.php"; $headerMenu1="Paramètres"; $headerMenu2="Voir"; require_once "headerMenu.php";  
$fic='assets/currentY';
//if(file_exists($fic)){  
//$currentYear=file_get_contents($fic); $currentYear=explode('*', $currentYear);$currentYear=$currentYear[1];

?>

<div class="container">
<div class="alert alert-success" style="left:70%"><strong>Année courante : <?= $_SESSION['currentY']??'indefinie' ?></strong></div>
<div class="row align-items-center">
    <?php include_once("modules/listAnnee.php");
    $currentYear=file_get_contents($fic); $currentYear=explode('*', $currentYear);$currentYear=$currentYear[1];
    ?>
</div><br><br><br>
<div class="row align-items-center">
    <?php include_once("modules/listNiveaux.php"); ?>
</div><br><br><br>
<div class="row align-items-center">
   <?php include_once("modules/listClasse.php"); ?>
</div>
</div>


<?php 
//}
require "footer.php";
?>