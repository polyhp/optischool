<?php
 if(isset($_POST['saveClasse']))
 { 

     if(!empty($_POST['Libelle']) && !empty($_POST['niveau']))
     {   
        $Libelle=$_POST['Libelle']; $niveau=$_POST['niveau'];
        $createClasse=$db->prepare("INSERT into classes (LibelleClasse, IdNiveau) VALUES (?,?) "); 
        $createClasse->execute([$Libelle, $niveau]);
         if($createClasse)
         {  
          $_POST=[];   $successMsgClasse="Niveau <span class='text-success'>$Libelle</span> crée";                                                                                  
         }
     }
 }

?>