<?php require "header.php"; $headerMenu1="Gestion" ; $headerMenu2="Employe";
//----------------------------------------------------------- Definir scolarites
require_once "modules/saveApprenant.php";      
require "headerMenu.php";

$currentYear=$_SESSION['currentY'];
?>


<style>
/* Style général du tableau */
.custom-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.custom-table th,
.custom-table td {
    padding: 12px;
    text-align: center;
    border: 1px solid #ddd;
}

.custom-table thead {
    background-color: #007bff;
    color: white;
}

.custom-table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

.custom-table tbody tr:nth-child(odd) {
    background-color: #ffffff;
}

.custom-table .spacing {
    height: 20px;
}

.custom-table .student-name {
    font-weight: bold;
    font-size: 18px;
    background-color: #e9ecef;
}

.custom-table .lesson-row td,
.custom-table .general-average td {
   /*padding: 10px;*/
}

.custom-table .bold {
    font-weight: bold;
}

.custom-table .final-average {
    font-size: 1.2em;
    background-color: #d4edda;
    color: #155724;
}

.custom-table .student-spacing {
    padding-top: 30px; /* Ajout d'un espace après chaque élève */
}
</style>




   <div class="container">
    <div class="page-inner">
       <?php include "modules/employes/creeremploye.php"; ?>
       <?php include "modules/employes/creertypeemploye.php"; ?>                            
       <?php //include "modules/depenses/directions.php"; ?>        
       <?php //include "modules/depenses/categorie.php"; ?>
      
     </div>
    </div>           
  

<?php require "footer.php" ?>




