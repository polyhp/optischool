<?php
if(isset($_POST['formParent'])){ $_SESSION['clear']=1;}
if(isset($_POST['formParentFeedback'])){ unset($_SESSION['clear']); }
if(isset($_SESSION['clear']) && $_SESSION['clear']=1){$formapprenant='none'; $formParent='block';}
if(!isset($_SESSION['clear'])){$formapprenant='block'; $formParent='none';}

if(isset($_POST['saveParent']))
{ 

    if(!empty($_POST['nomParent']) && !empty($_POST['prenomParent']) && !empty($_POST['sexeParent']) && !empty($_POST['contactParent']))
    {  
       
       $nomParent=$_POST['nomParent']; $prenomParent=$_POST['prenomParent']; $sexeParent=$_POST['sexeParent']; $contactParent=$_POST['contactParent']; $professionParent=$_POST['professionParent']; $adresseParent=$_POST['adresseParent'];
       $creerPar=$db->prepare("INSERT into parents (NomParent, PrenomParent, SexeParent, TelephoneParent, professionParent, adresseParent) VALUES (?,?,?,?,?,?) "); 
       $creerPar->execute([$nomParent, $prenomParent, $sexeParent, $contactParent, $professionParent, $adresseParent]);
        if($creerPar)
        {
            $successMsg="Parents crée avec succès";
        }
    }
}