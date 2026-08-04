<?php
require"../bd.php";
// DELIER
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
  
  
   echo $id;

$stmt = $db->prepare("DELETE FROM famille WHERE id=? ");
$stmt->execute([$id]);
 header("location:../creerApprenant.php");
  }
