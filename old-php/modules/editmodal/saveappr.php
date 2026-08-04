<?php
 if(isset($_POST['saveApprenantUpd']))
 { 
    $idY= $_SESSION['currentY_ID_SETTINGS'];

        $nomApprenant=$_POST['nomApprenant'];
         $prenomApprenant=$_POST['prenomApprenant'];
          $sexeApprenant=$_POST['SexeApprenant']; 
          $dateNaisApprenant=$_POST['dateNaisApprenant'];
           $idappr=$_POST['idappr'];
           $classeappr=$_POST['classeApprenant'];
        $creerAppr1=$db->query("UPDATE apprenants set NomApprenant='$nomApprenant', PrenomApprenant='$prenomApprenant', SexeApprenant='$sexeApprenant', DateNaisApprenant='$dateNaisApprenant' where IdApprenant='$idappr'"); 
        
        if($creerAppr1 && !empty($classeappr)) {
          $creerAppr=$db->query("UPDATE inscription set IdClasse='$classeappr' where IdApprenant='$idappr' AND inscription.AnneeScolaire='$idY'
          "); 
        
         if($creerAppr)
         {  
          $_POST=[];   $successMsgUpd="Mise à jour ✅";   
          $rdr="creerApprenant.php";                                                                               
         }
        }
 }

 if(isset($_POST['deleteappr']))
 { 
    $idY=$_SESSION['currentY_ID_SETTINGS'];

        $apprenantId=$_POST['deleteappr'];
       // Update the SQL query to set DateAbandon to the current date
       $sql = "UPDATE inscription SET Etat = 'abandon', DateAbandon = NOW() WHERE IdApprenant = ? AND AnneeScolaire = '$idY'";
       $stmt = $db->prepare($sql);
       
       // Execute the statement with the apprenant ID
       if ($stmt->execute([$apprenantId])) {
           // Optionally, you can add a success message or redirect
           $rdr="creerApprenant.php";                                                                               
       } else {
           // Handle potential errors
           echo "Une erreur est survenue lors de la mise à jour.";
       }
 }

 elseif(isset($_POST['deleteappr0']))
 { 
        $apprenantId=$_POST['deleteappr0'];
       // Update the SQL query to set DateAbandon to the current date
       $sql = "UPDATE inscription SET Etat = 'actif', DateAbandon = NULL WHERE IdApprenant = ? AND inscription.AnneeScolaire='$idY'";
       $stmt = $db->prepare($sql);
       
       // Execute the statement with the apprenant ID
       if ($stmt->execute([$apprenantId])) {
           // Optionally, you can add a success message or redirect
           $rdr="creerApprenant.php";                                                                               
       } else {
           // Handle potential errors
           echo "Une erreur est survenue lors de la mise à jour.";
       }
 }

 elseif(isset($_POST['deleteappr1']))
 { 
        $apprenantId=$_POST['deleteappr1'];
       // Update the SQL query to set DateAbandon to the current date
       $sql = "UPDATE inscription SET Etat = 'transfert', DateAbandon = NOW() WHERE IdApprenant = ? AND inscription.AnneeScolaire='$idY'";
       $stmt = $db->prepare($sql);
       
       // Execute the statement with the apprenant ID
       if ($stmt->execute([$apprenantId])) {
           // Optionally, you can add a success message or redirect
           $rdr="creerApprenant.php";                                                                               
       } else {
           // Handle potential errors
           echo "Une erreur est survenue lors de la mise à jour.";
       }
 }

