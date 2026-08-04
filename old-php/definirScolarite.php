<?php require "header.php"; $headerMenu1="Scolarite" ; $headerMenu2="Definir";
//----------------------------------------------------------- Definir scolarites
require_once "modules/saveScol.php";      
require "headerMenu.php";
$fic='assets/currentY';
?>

   <div class="container">
    <div class="page-inner">
     <div class="row">     
        
       <?php include "modules/formScol.php"; ?>
      
      </div>
     </div>
    </div>           
  


<?php require "footer.php" ?>




