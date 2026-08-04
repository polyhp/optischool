<?php require "header.php"; $headerMenu1="Scolarite" ; $headerMenu2="Definir";
//----------------------------------------------------------- Definir scolarites
require "headerMenu.php";

$currentYear=$_SESSION['currentY'];
?>

   <div class="container">
    <div class="page-inner">
        
       <?php include "modules/notes_Saisir.php"; ?>
       <?php include "modules/notes_Saisir_sec.php"; ?> 
       <br><br><br>      
       <?php include "modules/viewNotes.php"; ?>       
      
     </div>
    </div>           
  

<?php require "footer.php" ?>




