<?php require("../bd.php");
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
            $successMsgLier="bg-primary";
            $successMsgLier2="Parent lié(e)";
            header('location:../creerApprenant.php');
        }
      } catch(PDOException $e) {
        $successMsgLier="bg-danger";
        $successMsgLier2="Parent non lié(e)";
        header('location:../creerApprenant.php');
      }
    }
}