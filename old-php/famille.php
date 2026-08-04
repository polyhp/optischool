<?php 
//require "header.php"; $headerMenu1="Famille"; require_once "headerMenu.php";
require "bd.php";
//$apprs=$db->query("SELECT * FROM apprenants");
//$parents=$db->query("SELECT * FROM parents LIMIT 5");

if(isset($_POST['lier']))
{
    if(!empty($_POST['appr']) && !empty($_POST['parent']))
    {
      try{
        $appr=$_POST['appr']; $parent=$_POST['parent'];
        $lier=$db->prepare("INSERT into famille (IdApprenant, IdParent) VALUES (?,?) "); 
        $lier->execute([$appr,$parent]);
        if($lier)
        {
            $successMsg="Famille crée avec succès";
            //header('location:creerApprenant.php');
        }
      } catch(PDOException $e) {
        $errorMsg="Famille non créee";
      }
    }
}
?>






