<?php
require "header.php";
$headerMenu1 = "Paiement";
$headerMenu2 = "Statistiques";
require_once "modules/saveApprenant.php";      
require "headerMenu.php";

$currentYear = $_SESSION['currentY'];

// Récupération des dates saisies par l'utilisateur
$date1 = isset($_POST['date1']) ? $_POST['date1'] : '';
$date2 = isset($_POST['date2']) ? $_POST['date2'] : '';
$idY = $_SESSION['currentY_ID_SETTINGS'];

// Si aucune date n'est saisie, définir par défaut le début et la fin du mois en cours
if (empty($date1) && empty($date2)) {
    $date1 = date('Y-m-01'); // Premier jour du mois
    $date2 = date('Y-m-t'); // Dernier jour du mois
}

// Vérification du format des dates
if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $date1) || !preg_match("/^\d{4}-\d{2}-\d{2}$/", $date2)) {
    echo "<div class='alert alert-danger'>Format de date invalide. Utilisez le format YYYY-MM-DD.</div>";
    exit;
}

// Préparer la requête pour récupérer les paiements par date
$query = "
    SELECT 
        p.DatePaiement,
        SUM(CASE WHEN t.LibelleTypePaiement = 'SCOLARITE' THEN p.MontantPaye ELSE 0 END) AS totalScolarite,
        SUM(CASE WHEN t.LibelleTypePaiement = 'INSCRIPTION' THEN p.MontantPaye ELSE 0 END) AS totalInscription,
        SUM(CASE WHEN t.LibelleTypePaiement = 'REMISE' THEN p.MontantPaye ELSE 0 END) AS totalRemise,
        SUM(CASE WHEN t.LibelleTypePaiement NOT IN ('SCOLARITE', 'INSCRIPTION', 'REMISE') THEN p.MontantPaye ELSE 0 END) AS totalAutres,
        SUM(p.MontantPaye) AS totalGlobal
    FROM paiement p
    JOIN TypePaiement t ON p.IdTypePaiement = t.IdTypePaiement
    WHERE p.EstAnnule = 0 
    AND p.MontantPaye >= 0
    AND p.DatePaiement BETWEEN ? AND ?  
    AND p.AnneeScolaire = ? 
    GROUP BY p.DatePaiement
    ORDER BY p.DatePaiement
";

$stmt = $db->prepare($query);
$stmt->execute([$date1, $date2, $idY]);
$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card" style="border:2px solid #0d6efd">
                    <div class="card-header d-flex bg-primary" style="justify-content:center;" id="filtreON">
                        <h5 class="text-white">STATISTIQUES PAYEMENTS</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="row mb-3 align-items-end">
                                <div class="col-md-5">
                                    <label for="date1">Date 1</label>
                                    <input type="date" name="date1" id="date1" class="form-control" value="<?php echo htmlspecialchars($date1); ?>">
                                </div>
                                <div class="col-md-5">
                                    <label for="date2">Date 2</label>
                                    <input type="date" name="date2" id="date2" class="form-control" value="<?php echo htmlspecialchars($date2); ?>">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-success mt-4">Afficher</button>
                                </div>
                            </div>
                        </form>
                        <div class="container mt-2">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Date de Paiement</th>
                                        <th>Scolarité</th>
                                        <th>Inscription</th>
                                        <th>Remise</th>
                                        <th>Autres</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $totalGlobal = 0; // Pour le total global
                                    foreach ($paiements as $paiement) {
                                        echo "<tr>
                                            <td>" . htmlspecialchars($paiement['DatePaiement']) . "</td>
                                            <td>" . number_format($paiement['totalScolarite'], 0, ',', '.') . " F</td>
                                            <td>" . number_format($paiement['totalInscription'], 0, ',', '.') . " F</td>
                                            <td>" . number_format($paiement['totalRemise'], 0, ',', '.') . " F</td>
                                            <td>" . number_format($paiement['totalAutres'], 0, ',', '.') . " F</td>
                                            <td>" . number_format($paiement['totalGlobal'], 0, ',', '.') . " F</td>
                                        </tr>";
                                        $totalGlobal += $paiement['totalGlobal'];
                                    }
                                    ?>
                                    <tr class="table-success">
                                        <td colspan="5" class="text-center"><strong>TOTAL GENERAL</strong></td>
                                        <td><?php echo number_format($totalGlobal, 0, ',', '.'); ?> F</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nouvelle section pour les statistiques par année -->
        <div class="col-12 mt-4">
            <div class="card" style="border:2px solid #0d6efd">
                <div class="card-header d-flex bg-primary" style="justify-content:center;">
                    <h5 class="text-white">STATISTIQUES PAYEMENTS PAR ANNÉE</h5>
                </div>
                <div class="card-body">
                <div class="container mt-2">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Année Scolaire</th>
                                <th>Scolarité</th>
                                <th>Inscription</th>
                                <th>Autres</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $queryAnnee = "
                            SELECT 
                                a.libelle AS anneeScolaire,
                                SUM(CASE WHEN t.LibelleTypePaiement = 'SCOLARITE' THEN p.MontantPaye ELSE 0 END) AS totalScolarite,
                                SUM(CASE WHEN t.LibelleTypePaiement = 'INSCRIPTION' THEN p.MontantPaye ELSE 0 END) AS totalInscription,
                                SUM(CASE WHEN t.LibelleTypePaiement NOT IN ('SCOLARITE', 'INSCRIPTION') THEN p.MontantPaye ELSE 0 END) AS totalAutres,
                                SUM(p.MontantPaye) AS totalGlobal
                            FROM paiement p
                            LEFT JOIN TypePaiement t ON p.IdTypePaiement = t.IdTypePaiement
                            LEFT JOIN anneescolaire a ON p.AnneeScolaire = a.IdAnneeScolaire
                            WHERE p.EstAnnule = 0 
                            AND p.MontantPaye >= 0
                            GROUP BY a.libelle
                            ORDER BY a.libelle
                        ";
                        
                            // Exécution de la requête pour récupérer les paiements par année
                            $stmtAnnee = $db->prepare($queryAnnee);
                            $stmtAnnee->execute();
                            $statistiquesAnnee = $stmtAnnee->fetchAll(PDO::FETCH_ASSOC);

                            $totalGlobalAnnee = 0; // Total général par année

                            foreach ($statistiquesAnnee as $stat) {
                                echo "<tr>
                                    <td>" . htmlspecialchars($stat['anneeScolaire']) . "</td>
                                    <td>" . number_format($stat['totalScolarite'], 0, ',', '.') . " F</td>
                                    <td>" . number_format($stat['totalInscription'], 0, ',', '.') . " F</td>
                                    <td>" . number_format($stat['totalAutres'], 0, ',', '.') . " F</td>
                                    <td>" . number_format($stat['totalGlobal'], 0, ',', '.') . " F</td>
                                </tr>";
                                $totalGlobalAnnee += $stat['totalGlobal'];
                            }
                            ?>
                            <tr class="table-success">
                                <td colspan="4" class="text-center"><strong>TOTAL GENERAL</strong></td>
                                <td><?php echo number_format($totalGlobalAnnee, 0, ',', '.'); ?> F</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                </div>
            </div>
        </div>





















<!--
<div class="container mt-4">
    <h5 class="text-center">Détails des Inscriptions</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Année Scolaire</th>
                <th>Nombre d'Inscriptions</th>
                <th>Montant Total des Paiements</th>
                <th>Taux de Paiement (%)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Requête pour récupérer les détails des inscriptions et des paiements
            $stmtAnneeDetails = $db->prepare("
                SELECT 
                    a.libelle AS anneeScolaire,
                    COUNT(DISTINCT i.IdInscription) AS nombreInscriptions,
                    SUM(p.MontantPaye) AS totalPaiements
                FROM anneescolaire a
                LEFT JOIN inscription i ON i.AnneeScolaire = a.IdAnneeScolaire
                LEFT JOIN paiement p ON p.AnneeScolaire = a.IdAnneeScolaire AND p.EstAnnule = 0 AND p.MontantPaye >= 0
                GROUP BY a.libelle                
            ");
            $stmtAnneeDetails->execute();
            $detailsAnnee = $stmtAnneeDetails->fetchAll(PDO::FETCH_ASSOC);

            // Parcours des résultats pour afficher les détails
            foreach ($detailsAnnee as $detail) {
                // Calcul du taux de paiement
                // Ici, on suppose qu'il y a un montant moyen attendu par inscription
                // Remplacez 27466.67 par le montant moyen réel attendu par inscription
                $montantAttenduParInscription = 27466.67; // Montant moyen attendu par inscription

                // Calcul du taux de paiement, si nombre d'inscriptions > 0
                $tauxPaiement = $detail['nombreInscriptions'] > 0 
                    ? ($detail['totalPaiements'] / ($detail['nombreInscriptions'] * $montantAttenduParInscription)) * 100 
                    : 0;

                // Affichage de chaque ligne avec les données calculées
                echo "<tr>
                    <td>" . htmlspecialchars($detail['anneeScolaire']) . "</td>
                    <td>" . $detail['nombreInscriptions'] . "</td>
                    <td>" . number_format($detail['totalPaiements'], 0, ',', ' ') . " F</td>
                    <td>" . number_format($tauxPaiement, 2, ',', ' ') . " %</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</div>


-->





    </div>
</div>

<?php require "footer.php"; ?>
