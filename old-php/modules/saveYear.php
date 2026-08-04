<?php
if (isset($_POST['saveYear'])) { 
    if (!empty($_POST['debut']) && !empty($_POST['fin'])) {   
        $startDate = $_POST['debut']; 
        $endDate = $_POST['fin'];
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);

        // Extraire les années
        $startYear = $start->format('Y');
        $endYear = $end->format('Y');

        // Former le libellé de l'année
        $Libelle = $startYear . '-' . $endYear;

        // Vérifier l'existence
        $verify = $db->prepare("SELECT COUNT(*) FROM anneescolaire WHERE Libelle = ?");
        $verify->execute([$Libelle]);
        $verif = $verify->fetchColumn(); 

        if ($verif > 0) {
            $successMsgAnnee = "$Libelle <span class='text-danger'>EXISTE DÉJÀ</span>"; 
        } else {
            $createYear = $db->prepare("INSERT INTO anneescolaire (Libelle, DateDebut, DateFin) VALUES (?, ?, ?)"); 
            $createYear->execute([$Libelle, $startDate, $endDate]);
            
            if ($createYear) {  
                $_POST = [];   
                $successMsgAnnee = "Année <span class='text-success'>$Libelle</span> créée"; 
                // header("Location: seeSettings.php");
                // exit;                                                                                  
            } 
        }  
    }
}
?>
