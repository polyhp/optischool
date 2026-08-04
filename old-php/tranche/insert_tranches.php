<?php
require "../bd.php";

// Traitement des données soumises depuis le formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(!empty($_POST)){
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'montantTranche') !== false) {
            // Récupérer l'identifiant du niveau et l'index de la tranche
            preg_match('/montantTranche-(\d+)-(\d+)/', $key, $matches);
            $niveauId = $matches[1];
            $trancheIndex = $matches[2];

            $montantTranche = $value;
            $dateLimite = $_POST['dateLimitePaiement-' . $niveauId . '-' . $trancheIndex];
            $currentY=$_SESSION['currentY_ID_SETTINGS'];
            // Vérifier si la tranche existe déjà
            $queryCheck = "SELECT * FROM tranche WHERE IdNiveau = $niveauId AND MontantTranche = $montantTranche AND DateLimitePaiement = '$dateLimite'";
            $resultCheck = $db->query($queryCheck);
            
               if ($resultCheck->rowCount() <= 0) {  
                // Insertion de la nouvelle tranche 
                $queryInsert = "INSERT INTO tranche (IdNiveau,IdAnneeScolaire, DateLimitePaiement, MontantTranche) VALUES ('$niveauId', '$currentY', '$dateLimite', $montantTranche)";
                if ($db->query($queryInsert)) {
                    $message="Tranche(s) créee(s)";
                    header('location:../definirScolarite.php?status=". urlencode(1) . &message=Tranche(s) créée(s)');
                } else { 
                    echo "Erreur lors de l'insertion : ";
                    header('location:../definirScolarite.php?status=". urlencode(1) . &message=Erreur d(insertion');
                }
            } else {
                echo "Cette tranche existe déjà."; 
                header('location:../definirScolarite.php?status=". urlencode(1) . &message=Tranche existant');
            }
        }
    }
  } else{header('location:../definirScolarite.php?status=". urlencode(1) . &message=Formulaire vide');}
}

?>
