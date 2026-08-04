<?php require "header.php"; $headerMenu1="Paiement" ; $headerMenu2="Payer"; require "headerMenu.php"; 
//require_once "modules/saveApprenant.php";      
?>

   <div class="container">
    <div class="page-inner">
    
     <div class="row">     
        
       <?php include "modules/paie.php"; ?>
      
      </div>

       <?php include "typePaie.php"; ?>

     </div> 
    </div>           
  

<?php require "footer.php" ?>




