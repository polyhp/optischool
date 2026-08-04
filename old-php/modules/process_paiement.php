<?php
require '../bd.php'; // Inclure votre connexion à la base de données

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $idY = $_SESSION['currentY_ID_SETTINGS'];
    $date = $_POST['date'];
    $dateSaisie = $_POST['dateSaisie'];
    $trancheId = isset($_POST['tranche']) ? $_POST['tranche'] : 0;
    $apprenantId = $_POST['apprenant'];
    $modePaiement = isset($_POST['modePaiement']) ? $_POST['modePaiement'] : ''; // Valeur "ancien" si coché

    // Mise à jour du statut de l'inscription si modePaiement est "ancien"
    if ($modePaiement == 'on') {
        try {
            // Mettre à jour le statut de l'inscription en "ancien"
            $updateStatutQuery = "UPDATE inscription SET Statut = 'ancien' WHERE IdInscription = ?";
            $stmt = $db->prepare($updateStatutQuery);
            $stmt->execute([$apprenantId]);
            echo "Le statut de l'apprenant a été mis à jour en 'ancien'.<br>";
        } catch (PDOException $e) {
            echo "Erreur de mise à jour du statut: " . $e->getMessage();
        }
    }

    // Vérifier si c'est un paiement unique ou multiple
    if (isset($_POST['multiPaiement']) && $_POST['multiPaiement'] == 'on') {
        // Paiement multiple : traiter chaque type de paiement et son montant
        $typesPaiement = [];
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'montant_') === 0) { // C'est un montant pour un type de paiement
                $typeId = str_replace('montant_', '', $key);
                $montant = floatval($value);
                if ($montant > 0) {
                    $typesPaiement[] = ['typeId' => $typeId, 'montant' => $montant];
                }
            }
        }

        if (!empty($typesPaiement)) {
            try {
                // Vérifier l'état de l'inscription avant d'enregistrer chaque paiement
                $stmtStatut = $db->prepare("SELECT Statut FROM inscription WHERE IdInscription = ?");
                $stmtStatut->execute([$apprenantId]);
                $statut = $stmtStatut->fetchColumn(); echo $statut;

                // Récupérer le niveau de l'apprenant
                $stmt_ = $db->prepare("  
                SELECT n.IdNiveau   
                FROM inscription i  
                LEFT JOIN classes c ON i.IdClasse = c.IdClasse  
                LEFT JOIN niveaux n ON c.IdNiveau = n.IdNiveau  
                WHERE i.IdInscription = ?  
                ");
                $stmt_->execute([$apprenantId]);
                $result = $stmt_->fetch(PDO::FETCH_ASSOC);
                if ($result) { $niveau = $result['IdNiveau']; }

                // Vérification pour chaque paiement multiple
                foreach ($typesPaiement as $paiement) {
                    // Si l'inscription est "ancien", ne pas vérifier la validité du paiement
                    if ($statut != 'ancien' || $modePaiement!= 'ancien') {
                        // Récupérer le montant normal pour ce type de paiement et ce niveau
                        if ($paiement['typeId'] == 2) {  // Vérification uniquement pour le type de paiement spécifique
                            $stmtMontantNormal = $db->prepare("SELECT FRAIS_INSCRIPTION,classes.IdClasse FROM scolarite LEFT JOIN classes ON scolarite.NIVEAU_ID=classes.IdNiveau WHERE IdClasse = ? AND ANNEE_SCOLAIRE_ID=?");
                            $stmtMontantNormal->execute([$niveau,$idY]);
                            $montantNormal = $stmtMontantNormal->fetchColumn();

                            // Récupérer le montant déjà payé pour ce type de paiement (hors paiements annulés)
                            $stmtTotalPaye = $db->prepare("SELECT SUM(MontantPaye) FROM paiement WHERE IdInscription = ? AND AnneeScolaire = '$idY' AND IdTypePaiement = 1 AND EstAnnule = 0");
                            $stmtTotalPaye->execute([$apprenantId]);
                            $totalPaye = $stmtTotalPaye->fetchColumn();

                            // Calculer le reste à payer
                            $resteAPayer = $montantNormal - $totalPaye;
                            // Vérifier si le montant saisi est supérieur à ce qui reste à payer
                            if ($resteAPayer > 0) {
                                header('location:../paie.php?alert=Inscription Restant');
                                exit;
                            }
                        }
                    } 

                     // Enregistrer chaque paiement multiple dans la base de données
                    $stmt = $db->prepare("INSERT INTO paiement (IdInscription, IdTypePaiement, DatePaiement, DateSaisie, MontantPaye, IdTranche, AnneeScolaire) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$apprenantId, $paiement['typeId'], $date, $dateSaisie, $paiement['montant'], $trancheId, $idY]);
                }

                echo "Paiement(s) multiple(s) enregistré(s) avec succès!";
                header('location:../paie.php');
            } catch (PDOException $e) {
                echo "Erreur: " . $e->getMessage();
            }
        } else {
            header('location:../paie.php?alert=Saisir les montants.');
            exit;
        }
    } else {
        // Paiement unique : vérifier les champs pour un paiement unique
        $typePaiementId = $_POST['typePaiement'];
        $montant = $_POST['montant'];

        // Si le statut est "ancien", on ne vérifie pas le paiement
        $stmtStatut = $db->prepare("SELECT Statut FROM inscription WHERE IdInscription = ?");
        $stmtStatut->execute([$apprenantId]);
        $statut = $stmtStatut->fetchColumn();

        if ($statut != 'ancien') {
            // Récupérer l'ID du niveau depuis l'inscription
            $stmt_ = $db->prepare("  
            SELECT n.IdNiveau   
            FROM inscription i  
            LEFT JOIN classes c ON i.IdClasse = c.IdClasse  
            LEFT JOIN niveaux n ON c.IdNiveau = n.IdNiveau  
            WHERE i.IdInscription = ?  
            ");
            $stmt_->execute([$apprenantId]);
            $result = $stmt_->fetch(PDO::FETCH_ASSOC);
            if ($result) { $niveau = $result['IdNiveau']; }

            try {
                // Si l'IdTypePaiement est différent de 1 ou 2, on effectue les vérifications supplémentaires
                if ($typePaiementId == 2) {
                    // Récupérer le montant normal pour ce type de paiement et ce niveau
                    $stmtMontantNormal = $db->prepare("SELECT FRAIS_INSCRIPTION,classes.IdClasse FROM scolarite LEFT JOIN classes ON scolarite.NIVEAU_ID=classes.IdNiveau WHERE IdClasse = ? AND ANNEE_SCOLAIRE_ID=? ");
                    $stmtMontantNormal->execute([$niveau,$idY]);
                    $montantNormal = $stmtMontantNormal->fetchColumn();

                    // Récupérer le montant déjà payé pour ce type de paiement (hors paiements annulés)
                    $stmtTotalPaye = $db->prepare("SELECT SUM(MontantPaye) FROM paiement WHERE IdInscription = ? AND AnneeScolaire = '$idY' AND IdTypePaiement = 1 AND EstAnnule = 0");
                    $stmtTotalPaye->execute([$apprenantId]);
                    $totalPaye = $stmtTotalPaye->fetchColumn();

                    // Calculer le reste à payer
                    $resteAPayer = $montantNormal - $totalPaye;
                    // Vérifier si le montant saisi est supérieur à ce qui reste à payer
                    if ($resteAPayer > 0) {
                        header('location:../paie.php?alert=Inscription Restant');
                        exit;
                    }
                }

                // Enregistrer le paiement unique dans la base de données
                $stmt = $db->prepare("INSERT INTO paiement (IdInscription, IdTypePaiement, DatePaiement, DateSaisie, MontantPaye, IdTranche, AnneeScolaire) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$apprenantId, $typePaiementId, $date, $dateSaisie, $montant, $trancheId, $idY]);

                echo "Paiement enregistré avec succès!";
                header('location:../paie.php');
            } catch (PDOException $e) {
                echo "Erreur: " . $e->getMessage();
            }
        } else {
            // Si l'inscription est "ancien", on passe directement à l'enregistrement sans vérifier le paiement
            try {
                $stmt = $db->prepare("INSERT INTO paiement (IdInscription, IdTypePaiement, DatePaiement, DateSaisie, MontantPaye, IdTranche, AnneeScolaire) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$apprenantId, $typePaiementId, $date, $dateSaisie, $montant, $trancheId, $idY]);
                
                echo "Paiement enregistré pour un statut ancien.";
               // header('location:../paie.php');
            } catch (PDOException $e) {
                echo "Erreur: " . $e->getMessage();
            }
        }
    }
} else {
    echo "Méthode non autorisée.";
}
?>
