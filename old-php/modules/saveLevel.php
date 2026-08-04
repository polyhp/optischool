<?php
$availableYear = $db->query("SELECT currentY FROM settings");
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['editLevel'])) {
        // Mise à jour d'un niveau
        $id = $_POST['id'];
        $code = $_POST['code'];
        $libelle = $_POST['Libelle'];
        $cycle = $_POST['cycle'];

        $stmt = $db->prepare("UPDATE niveaux SET code = ?, Libelle = ?, idcycle = ? WHERE idniveau = ?");
        $stmt->execute([$code, $libelle, $cycle, $id]);

        $successMsgLevel = "Classe $libelle mis à jour avec succès.";
    }

    // Traitement de la création d'un niveau
    if (isset($_POST['saveLevel'])) {
        if($availableYear->rowCount() > 0){  
        $code = $_POST['code'];
        $libelle = $_POST['Libelle'];
        $cycle = $_POST['cycle'];

        $stmt = $db->prepare("INSERT INTO niveaux (code, Libelle, idcycle) VALUES (?, ?, ?)");
        $stmt->execute([$code, $libelle, $cycle]);

        $successMsgLevel = "Classe $libelle créé avec succès.";
    } else{$successMsgLevel="<span class='text-danger'>Année courante inexistante</span>";}
}

// Traitement de la suppressions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $db->prepare("DELETE FROM niveaux WHERE idniveau = ?");
    $stmt->execute([$id]);
    
    //$successMsgLevel = "<strong><h6 class='text-danger'>Niveau supprimé</h6></strong>"; 
}
}  
?>