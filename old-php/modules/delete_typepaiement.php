<?php require_once "../bd.php";

if(isset($_GET['id']))
{
$id=$_GET['id'];
if($id>2){
$db->query("DELETE FROM typepaiement WHERE IdTypePaiement='$id'");
}
header('location:../paie.php');
}