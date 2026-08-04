<?php
// Inclusion de la connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['saveScol'])) {
    // Récupération des valeurs du formulaire
    $inscriptions = $_POST['insc'];
    $scolarites = $_POST['scol'];
    $currentYear=$_SESSION['currentY_ID_SETTINGS'];
    $anneeScolaireId =$currentYear;


    try {
        // Démarrer une transaction
        $db->beginTransaction();
      
        foreach ($inscriptions as $niveauId => $fraisInscription) {
            $fraisScolarite = isset($scolarites[$niveauId]) ? $scolarites[$niveauId] : 0;

            // Vérifier si une entrée existe déjà pour ce niveau
            $stmt = $db->prepare("SELECT COUNT(*) FROM scolarite WHERE NIVEAU_ID = :niveauId AND ANNEE_SCOLAIRE_ID = :anneeScolaireId");
            $stmt->execute([':niveauId' => $niveauId, ':anneeScolaireId' => $anneeScolaireId]);
            $exists = $stmt->fetchColumn();

            if ($exists) { 
                // Si l'entrée existe, on met à jour
                $updateStmt = $db->prepare("UPDATE scolarite SET FRAIS_INSCRIPTION = :fraisInscription, FRAIS_SCOLARITE = :fraisScolarite WHERE NIVEAU_ID = :niveauId AND ANNEE_SCOLAIRE_ID = :anneeScolaireId");
                $updateStmt->execute([
                    ':fraisInscription' => $fraisInscription,
                    ':fraisScolarite' => $fraisScolarite,
                    ':niveauId' => $niveauId,
                    ':anneeScolaireId' => $anneeScolaireId
                ]);
            } else { 
                // Sinon, on insère une nouvelle entrée
                $insertStmt = $db->query("INSERT INTO scolarite (ANNEE_SCOLAIRE_ID, NIVEAU_ID, FRAIS_INSCRIPTION, FRAIS_SCOLARITE) VALUES ('$anneeScolaireId','$niveauId','$fraisInscription','$fraisScolarite')");
             
            }
        }

        // Valider la transaction
        $db->commit();
        $successMsg = "<p class='text-success'>✅✅✅</p>";
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        $db->rollBack();
        $errorMsg = "Une erreur est survenue : " . $e->getMessage();
    }
}

// Reste de ton code pour afficher le formulaire ou les messages
?>

