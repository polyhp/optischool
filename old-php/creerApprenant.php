<?php

// Inclure l'en-tête et définir les variables de menu
require "header.php"; 
$headerMenu1 = "Module"; 
$headerMenu2 = "Apprenants";

//-----------------------------------------------------------
// Inclusions pour la gestion des apprenants et des parents
//-----------------------------------------------------------
require_once "modules/saveApprenant.php";
require_once "modules/saveParent.php";
require_once "modules/editmodal/saveappr.php";

// Affichage du menu d'en-tête
require "headerMenu.php"; 
?>

<!-- Début de la section de contenu principal -->
<div class="container">
    <!-- Zone de formulaire ou de boutons pour la gestion des parents ou apprenants -->

    <!-- Zone d'affichage des messages de succès -->
    <div class="row">
        <div class="col-12 text-center">
            <?php if (isset($successMsgAppr)) { ?>
                <div class="alert alert-success" id="successMessage">
                    <strong><?php echo $successMsgAppr; ?></strong>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Section principale pour le contenu de la page (formulaire d'apprenant) -->
    <div class="page-inner">
        <div class="col-12">
            <?php include "formApprenant.php"; ?>
        </div>
    </div>
</div>

<!-- Inclure le pied de page -->
<?php require "footer.php"; ?>
