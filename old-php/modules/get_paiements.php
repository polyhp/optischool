<?php
require '../bd.php'; // Inclure votre connexion à la base de données

// Récupérer les paramètres de filtrage
$idY = $_SESSION['currentY_ID_SETTINGS'];
$idNiveau = isset($_POST['niveau']) ? $_POST['niveau'] : ''; 
$idInsc = isset($_POST['apprenantt']) ? $_POST['apprenantt'] : ''; 
$idTypePaiement = isset($_POST['typePaiement']) ? $_POST['typePaiement'] : ''; 
$dateFiltre = isset($_POST['dateFiltre']) ? $_POST['dateFiltre'] : null;
//var_dump ($idTypePaiement);

// Vérifier si la dateFiltre est définie et valide
if ($dateFiltre && !DateTime::createFromFormat('Y-m-d', $dateFiltre)) {
    // La date est invalide
    echo "<p class='text-danger'>La date choisie est invalide. Veuillez entrer une date au format 'YYYY-MM-DD'.</p>";
    exit; // Arrêter l'exécution du script
}

// Construire la requête SQL de base
$query = "SELECT p.IdPaiement, p.DatePaiement, a.NomApprenant, a.PrenomApprenant, c.LibelleClasse, 
                 t.LibelleTypePaiement, p.AnneeScolaire, p.EstAnnule, p.MontantPaye
          FROM paiement p
          LEFT JOIN inscription i ON p.IdInscription = i.IdInscription
          LEFT JOIN apprenants a ON a.IdApprenant = i.IdApprenant 
          LEFT JOIN classes c ON i.IdClasse = c.IdClasse
          LEFT JOIN TypePaiement t ON p.IdTypePaiement = t.IdTypePaiement
          WHERE p.AnneeScolaire = ? and p.MontantPaye >= 0 and p.EstAnnule = 0"; // Filtrer pour les paiements de l'année scolaire

$params = [$idY]; // Paramètre pour l'année scolaire

// Vérifier si aucun filtre n'est sélectionné
$filtreSelectionne = !empty($idNiveau) || !empty($idInsc) || !empty($idTypePaiement) || !empty($dateFiltre);

if (!$filtreSelectionne) {
    // Ajouter un filtre pour ne montrer que les paiements du jour si aucun filtre n'est sélectionné
    $dateDuJour = date('Y-m-d'); // Récupérer la date du jour
    $query .= " AND DATE(p.DatePaiement) = ?"; 
    $params[] = $dateDuJour; // Filtrer par la date du jour
}

// Filtrage par niveau
if (!empty($idNiveau)) {
    $query .= " AND c.IdNiveau = ?";
    $params[] = $idNiveau;
}

// Filtrage par inscription
if (!empty($idInsc)) {
    $query .= " AND i.IdInscription = ?"; 
    $params[] = $idInsc; 
}

// Filtrage par type de paiement
if (!empty($idTypePaiement)) {
    $query .= " AND p.IdTypePaiement = ?"; 
    $params[] = $idTypePaiement; 
}

// Filtrage par date de paiement (si spécifié)
if (!empty($dateFiltre)) {
    $query .= " AND p.DatePaiement = ?"; 
    $params[] = $dateFiltre; 
}

// Tri par date de paiement
$query .= " ORDER BY p.DatePaiement ASC";

// Exécuter la requête pour récupérer les paiements
$stmt = $db->prepare($query);
$stmt->execute($params); 
$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculer le montant total des paiements par type
$totalMontants = []; // Pour stocker les montants par type
$grandTotal = 0; // Pour stocker le grand total

foreach ($paiements as $paiement) {
    if ($paiement['MontantPaye'] > 0) {
        $typePaiement = $paiement['LibelleTypePaiement'];
        if (!isset($totalMontants[$typePaiement])) {
            $totalMontants[$typePaiement] = 0;
        }
        $totalMontants[$typePaiement] += $paiement['MontantPaye'];
        $grandTotal += $paiement['MontantPaye'];
    }
}
// Générer le tableau HTML des paiements
if (count($paiements) > 0) {
    echo "<div class='table-responsive' style='max-width: 100%; margin: 0 auto;'>";
    echo "<table class='table table-sm table-bordered'>";
    echo "<thead>
            <tr>
                <th class='bg-success text-white'>Date de Paiement</th>
                <th class='bg-success text-white'>Apprenant</th>
                <th class='bg-success text-white'>Classe</th>
                <th class='bg-success text-white'>Type de Paiement</th>
                <th class='bg-success text-white'>Montant</th>
                <th class='bg-danger text-white'>Actions</th>
            </tr>
          </thead>";
    echo "<tbody>";

    foreach ($paiements as $paiement) {
        // Vérifier que le montant est positif avant d'afficher
        if ($paiement['MontantPaye'] < 0) {
            continue; // Passer ce paiement si le montant est négatif
        }

        echo "<tr>
                <td>{$paiement['DatePaiement']}</td>
                <td>{$paiement['NomApprenant']} {$paiement['PrenomApprenant']}</td>
                <td>{$paiement['LibelleClasse']}</td>
                <td>{$paiement['LibelleTypePaiement']}</td>
                <td>" . number_format($paiement['MontantPaye'], 0, '.', '.') . " F</td>"; // Remplacer la virgule par un point

        echo "<td>";

        // Vérification de l'état du paiement
        if ($paiement['EstAnnule'] != 0) {
            // Afficher "Annulé" en rouge
            echo "<span class='text-danger'><strong>Annulé</strong></span>";
        } else {
            // Affichage du bouton d'annulation
            echo "<button class='btn btn-danger' onclick='annulerPaiement({$paiement['IdPaiement']})'>Annuler</button>";
        }

        echo "</td></tr>";
    }

    echo "</tbody></table>";
    echo "</div>";
    
    // Affichage des totaux par type de paiement dans un tableau
    echo "<div class='table-responsive mt-4' style='max-width: 600px; margin: 0 auto;'>";
    echo "<table class='table table-bordered table-striped'>";
    echo "<thead>
            <tr>
                <th class='bg-primary text-white'>Type de Paiement</th>
                <th class='bg-primary text-white'>Montant</th>
            </tr>
          </thead>";
    echo "<tbody>";

    foreach ($totalMontants as $type => $montant) {
        echo "<tr>
                <td class=''>{$type}</td>
                <td class=''>" . number_format($montant, 0, '.', '.') . " F</td> <!-- Remplacer la virgule par un point -->
              </tr>";
    }

    // Affichage du grand total
    echo "<tr class='bg-success text-white'>
            <td class='bg-primary text-white'><strong>MONTANT TOTAL DES PAIEMENTS</strong></td>
            <td class='bg-primary text-white'><strong>" . number_format($grandTotal, 0, '.', '.') . " F</strong></td> <!-- Remplacer la virgule par un point -->
          </tr>";

    echo "</tbody></table>";
    echo "</div>";
} else {
    echo "<p class='text-danger'>Aucun paiement trouvé pour les critères sélectionnés.</p>";
}
?>
