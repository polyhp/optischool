<?php
$idY= $_SESSION['currentY_ID_SETTINGS'];

if (isset($_POST['apprenantt'])) {
    $id = $_POST['apprenantt'];
// Construire la requête SQL de base
$query = "SELECT p.IdPaiement, a.NomApprenant, a.PrenomApprenant, c.LibelleClasse, 
                 t.LibelleTypePaiement, p.DatePaiement, p.MontantPaye, p.EstAnnule
          FROM paiement p
          JOIN inscription i ON p.IdInscription = i.IdInscription
          JOIN apprenants a ON a.IdApprenant = i.IdApprenant
          JOIN classes c ON i.IdClasse = c.IdClasse
          JOIN TypePaiement t ON p.IdTypePaiement = t.IdTypePaiement
          WHERE 1=1 AND i.AnneeScolaire='$idY'"; 

$params = []; 


// Filtrage par inscription
if (!empty($id)) {
    $query .= " AND i.IdInscription = ?"; 
    $params[] = $id; 
    $state="none";
}

// Regrouper par apprenant, classe et type de paiement pour tri
$query .= " ORDER BY a.NomApprenant, a.PrenomApprenant, c.LibelleClasse, t.LibelleTypePaiement, p.DatePaiement ASC";

$stmt = $db->prepare($query);
$stmt->execute($params); 
$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Générer le tableau HTML des paiements
if (count($paiements) > 0) {
    echo "<div class='table-responsive'>";
    echo "<table class='table table-bordered'>";
    echo "<thead>
            <tr>
                <th class='bg bg-success'>Apprenant</th>
                <th class='bg bg-success'>Classe</th>
                <th class='bg bg-success'>Type de Paiement</th>
                <th class='bg bg-success'>Date de Paiement</th>
                <th class='bg bg-success'>Montant</th>
                <th class='bg bg-danger'>Actions</th>
            </tr>
          </thead>";
    echo "<tbody>";

    $currentApprenant = '';
    $currentClasse = '';
    
    // Tableau pour accumuler les totaux par type de paiement
    $totauxPaiements = [];

    foreach ($paiements as $paiement) {
        // Vérifier si l'apprenant ou la classe a changé
        if ($currentApprenant != "{$paiement['NomApprenant']} {$paiement['PrenomApprenant']}" || $currentClasse != $paiement['LibelleClasse']) {
            // Fermer les lignes précédentes avant de passer au prochain apprenant
            if ($currentApprenant != '') {
                // Afficher les totaux pour l'apprenant actuel
                foreach ($totauxPaiements as $type => $total) {
                    echo "<tr>
                            <td colspan='4' class='text-right'><strong>Total pour $type :</strong></td>
                            <td colspan='2'>" . number_format($total, 2) . " €</td>
                          </tr>";
                }
                $totauxPaiements = []; // Réinitialiser les totaux
            }

            $currentApprenant = "{$paiement['NomApprenant']} {$paiement['PrenomApprenant']}";
            $currentClasse = $paiement['LibelleClasse'];

            // Initialiser les totaux pour le nouvel apprenant
            $totauxPaiements = [];

            echo "<tr>
                    <td rowspan='1'>{$currentApprenant}</td>
                    <td rowspan='1'>{$currentClasse}</td>
                    <td>{$paiement['LibelleTypePaiement']}</td>
                    <td>{$paiement['DatePaiement']}</td>
                    <td>{$paiement['MontantPaye']}</td>
                    <td>";

            // Condition pour afficher le bouton d'annulation
            if ($paiement['MontantPaye'] >= 0 && $paiement['EstAnnule'] == 0) {
                echo "<button class='btn btn-danger' onclick='annulerPaiement({$paiement['IdPaiement']})'>Annuler</button>";
            } else {
                echo "N/A";
            }
                    
            echo "</td></tr>";

            // Accumuler le montant selon le type de paiement
            $typePaiement = $paiement['LibelleTypePaiement'];
            if (!isset($totauxPaiements[$typePaiement])) {
                $totauxPaiements[$typePaiement] = 0;
            }
            $totauxPaiements[$typePaiement] += $paiement['MontantPaye'];
        } else {
            // Continuer pour le même apprenant et classe avec les nouveaux paiements
            echo "<tr>
                    <td></td>
                    <td></td>
                    <td>{$paiement['LibelleTypePaiement']}</td>
                    <td>{$paiement['DatePaiement']}</td>
                    <td>{$paiement['MontantPaye']}</td>
                    <td>";

            // Condition pour afficher le bouton d'annulation
            if ($paiement['MontantPaye'] >= 0 && $paiement['EstAnnule'] == 0) {
                echo "<button class='btn btn-danger' onclick='annulerPaiement({$paiement['IdPaiement']})'>Annuler</button>";
            } else {
                echo "<em class='text-danger'><strong>Annulé</strong></em>";
            }

            echo "</td></tr>";

            // Accumuler le montant selon le type de paiement
            $typePaiement = $paiement['LibelleTypePaiement'];
            if (!isset($totauxPaiements[$typePaiement])) {
                $totauxPaiements[$typePaiement] = 0;
            }
            $totauxPaiements[$typePaiement] += $paiement['MontantPaye'];
        }
    }
    
    // Afficher les totaux pour le dernier apprenant
    if ($currentApprenant != '') {
        foreach ($totauxPaiements as $type => $total) {
            echo "<tr>
                    <td colspan='4' class='text-right fw-bold  bg-light'><strong>Total pour $type :</strong></td>
                    <td colspan='2' class='bg-light'>" . number_format($total, 2) . " F</td>
                  </tr>";
        }
    }

    echo "</tbody></table></div>";
} else {
    echo "<p>Aucun paiement trouvé pour les critères sélectionnés.</p>";
}

} 
