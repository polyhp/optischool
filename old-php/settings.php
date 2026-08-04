<?php 
require "header.php"; $headerMenu1="Paramètres"; $headerMenu2="Definir"; require_once "headerMenu.php";

//----------------------------------------------------------- CREATION D'UNE ANNEE
require_once "modules/saveYear.php";      
//----------------------------------------------------------- CREATION D'UN NIVEAU
//require_once "modules/saveLevel.php";
//----------------------------------------------------------- CREATION D'UNE CLASSE
require_once "modules/saveClasse.php";
?>

<div class="container">
<div class="row align-items-center">
  <div class="col-md-6">
    <?php include_once("modules/createAnnee.php"); ?>
  </div>
  <div class="col-md-6">
    <?php include_once("modules/createNiveaux.php"); ?>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
   <?php include_once("modules/createClasse.php"); ?>
  </div>
  <div class="col-md-6">
  <?php include_once("modules/listAnnee.php"); ?>
  </div>
</div>

</div>


<?php include_once 'refresh.php';  ?>

<?php 
require "footer.php";
?>