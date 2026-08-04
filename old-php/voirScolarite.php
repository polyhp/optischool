<?php require "header.php"; $headerMenu1="Scolarite" ; $headerMenu2="Definir";
//----------------------------------------------------------- Definir scolarites
require_once "modules/saveApprenant.php";      
require "headerMenu.php";

$currentYear=$_SESSION['currentY'];
?>

   <div class="container">
    <div class="page-inner">
    <div class="alert alert-success" style="left:70%"><strong>Année courante : <?php echo $currentYear ?></strong></div>
     <div class="row">     
        
       <?php include "modules/listScol.php"; ?>
      
      </div>
     </div>
    </div>           
  

<?php require "footer.php" ?>




