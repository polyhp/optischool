<?php require "header.php"; $headerMenu1="Scolarite" ; $headerMenu2="Definir";
require "headerMenu.php";

$currentYear=$_SESSION['currentY'];
?>

   <div class="container">
    <div class="page-inner">
        
       <?php include "modules/genNotes.php"; ?>
        
      
     </div>
    </div>           
  

<?php require "footer.php" ?>




