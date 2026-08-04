<?php
require "header.php"; 
$headerMenu1 = "Module"; 
$headerMenu2 = "Apprenants";
require "headerMenu.php"; 
?>






<div class="container">
    <div class="page-inner">
        <div class="col-12">
            <?php include "modules/cours.php"; ?>
        </div>
    </div>
</div>







<!-- Inclure le pied de page -->
<?php require "footer.php"; ?>
