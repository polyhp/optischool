<?php require "header.php"; $headerMenu1="Module" ; $headerMenu2="Inscription"; require "headerMenu.php"; require "modules/saveInsc.php";
?>



   <div class="container">
    <div class="page-inner">
     <div class="row">     
        <div class="alert alert-success" style="left:70%"><strong>Année courante : <?php echo $currentYear ?></strong></div>
       <?php include "modules/formInsc.php"; ?>
      
      </div>
      <div class="row"> 
      <?php include "modules/listInsc.php"; ?>
      </div>
     </div>
    </div>           
  




<?php require "footer.php" ?>




