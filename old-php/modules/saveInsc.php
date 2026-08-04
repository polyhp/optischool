<?php
 if(isset($_POST['saveApprenant']))
 { 

     if(!empty($_SESSION['appr']) && !empty($_POST['classeApprenant']))
     {   
        $fic='assets/currentY';
        $currentYear=file_get_contents($fic); $currentYear=explode('*', $currentYear);$currentYear=$currentYear[0];
        $appr=$_SESSION['appr']; $classe=$_POST['classe'];
        $createInsc=$db->prepare("INSERT into inscription (IdApprenant, AnneeScolaire, IdClasse) VALUES (?,?,?) "); 
        $createInsc->execute([$appr, $currentYear, $classe]);
         if($createInsc)
         {  
          $_POST=[];   $successMsg="Inscription <span class='text-success'>éffectuée</span>";                                                                                  
         }
     }
 } 

?>