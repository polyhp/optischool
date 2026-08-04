<?php
require "header.php";
$headerMenu1 = "Paiement";
$headerMenu2 = "Statistiques";
require_once "modules/saveApprenant.php";      
require "headerMenu.php";

$currentYear = $_SESSION['currentY'];
$idY = $_SESSION['currentY_ID_SETTINGS'];

// Récupérer les frais de scolarité par niveau
$scolariteQuery = "
    SELECT NIVEAU_ID, FRAIS_SCOLARITE
    FROM scolarite
    WHERE ANNEE_SCOLAIRE_ID = ?
";
$stmt = $db->prepare($scolariteQuery);
$stmt->execute([$idY]);
$scolarites = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer un tableau pour les montants par niveau
$montantsParNiveau = [];
foreach ($scolarites as $scolarite) {
    $montantsParNiveau[$scolarite['NIVEAU_ID']] = [
        'frais_scolarite' => $scolarite['FRAIS_SCOLARITE']
    ];
}

// Déterminer la date pour les paiements (aujourd'hui par défaut)
$datePaiement = date('Y-m-d');
$selectedClass = null; // Initialiser la variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['selected_class'])) {
        $selectedClass = $_POST['selected_class'];
    }
    if (!empty($_POST['date_paiement'])) {
        $datePaiement = $_POST['date_paiement'];
    }
}

$paiementsQuery = "
    SELECT i.IdApprenant, SUM(p.MontantPaye) AS totalPaye
    FROM paiement p
    JOIN inscription i ON p.IdInscription = i.IdInscription
    WHERE p.EstAnnule = 0 AND p.DatePaiement <= ? 
    AND p.MontantPaye > 0
    AND p.AnneeScolaire = ? AND p.IdTypePaiement = 1
    GROUP BY i.IdApprenant
";

$stmt = $db->prepare($paiementsQuery);
$stmt->execute([$datePaiement, $idY]);
$paiements = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // idApprenant => totalPaye
$stmt = $db->prepare($paiementsQuery);
$stmt->execute([$datePaiement, $idY]);
$paiements = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // idApprenant => totalPaye

// Récupérer les tranches pour chaque niveau
$tranchesQuery = "
    SELECT IdTranche, IdNiveau, DateLimitePaiement, MontantTranche
    FROM tranche
    WHERE IdNiveau IN (SELECT NIVEAU_ID FROM scolarite WHERE ANNEE_SCOLAIRE_ID = ?)
";
$stmt = $db->prepare($tranchesQuery);
$stmt->execute([$idY]);
$tranches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer un tableau pour les impayés
$impayesParClasse = [];

// Récupérer les apprenants en fonction de la classe sélectionnée ou tous les apprenants
if (!empty($selectedClass)) {
    // Récupérer les apprenants de la classe sélectionnée
    $apprenantsQuery = "
        SELECT a.IdApprenant, a.NomApprenant, a.PrenomApprenant, c.LibelleClasse, c.IdNiveau
        FROM apprenants a
        JOIN inscription i ON a.IdApprenant = i.IdApprenant
        JOIN classes c ON i.IdClasse = c.IdClasse
        WHERE i.IdClasse = ?
    ";
    $stmt = $db->prepare($apprenantsQuery);
    $stmt->execute([$selectedClass]);
    $apprenants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Récupérer tous les apprenants
    $apprenantsQuery = "
        SELECT a.IdApprenant, a.NomApprenant, a.PrenomApprenant, c.LibelleClasse, c.IdNiveau
        FROM apprenants a
        JOIN inscription i ON a.IdApprenant = i.IdApprenant
        JOIN classes c ON i.IdClasse = c.IdClasse WHERE
        i.AnneeScolaire= '$idY'
    ";
    $stmt = $db->prepare($apprenantsQuery);
    $stmt->execute();
    $apprenants = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer les moratoires pour les apprenants
$moratoiresQuery = "
    SELECT moratoire.IdInscription, DateLimiteMoratoire
    FROM moratoire LEFT JOIN inscription ON moratoire.IdInscription=inscription.IdInscription
    WHERE DateLimiteMoratoire > ? AND inscription.AnneeScolaire= '$idY'
";
$stmt = $db->prepare($moratoiresQuery);
$stmt->execute([$datePaiement]);
$moratoires = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // IdInscription => DateLimiteMoratoire

foreach ($apprenants as $apprenant) {
    // Montant payé par l'apprenant
    $montantPaye = isset($paiements[$apprenant['IdApprenant']]) ? $paiements[$apprenant['IdApprenant']] : 0;

    // Récupérer les tranches spécifiques à ce niveau
    $montantDues = 0;

    foreach ($tranches as $tranche) {
        if ($tranche['IdNiveau'] == $apprenant['IdNiveau'] && $tranche['DateLimitePaiement'] < $datePaiement) {
            $montantDues += $tranche['MontantTranche'];
        }
    }

    // Si le montant dû n'est pas payé, on l'ajoute à la liste des impayés
    if ($montantPaye < $montantDues) {
        $classe = $apprenant['LibelleClasse'];
        if (!isset($impayesParClasse[$classe])) {
            $impayesParClasse[$classe] = [
                'totalDues' => 0,
                'apprenants' => []
            ];
        }
        $impayesParClasse[$classe]['totalDues'] += $montantDues; // Ajouter le montant dû
        $hasMoratoire = array_key_exists($apprenant['IdApprenant'], $moratoires);

        $impayesParClasse[$classe]['apprenants'][] = [
            'nom' => $apprenant['NomApprenant'],
            'prenom' => $apprenant['PrenomApprenant'],
            'totalPaye' => $montantPaye,
            'montantDues' => $montantDues,
            'moratoire' => $hasMoratoire ? 'Moratoire' : '▬' // Indiquer s'il y a un moratoire
        ];
    }
}

// Récupérer les classes pour la liste déroulante
$classesQuery = "SELECT IdClasse, LibelleClasse FROM classes";
$stmt = $db->prepare($classesQuery);
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card" style="border:2px solid #0d6efd">
                    <div class="card-header d-flex bg-primary" style="justify-content:center;" id="filtreON">
                        <h5 class="text-white">IMPAYES (SCOLARITÉ)</h5>
                    </div>
                    <div class="card-body">
                        <!-- Formulaire pour sélectionner la date et la classe -->
                        <form method="POST" class="mb-3">
                            <div class="row align-items-end">
                                <div class="col-md-6 mb-2">
                                    <label for="selected_class" class="form-label">
                                        <i class="fas fa-users"></i> Choisir une classe :
                                    </label>
                                    <select id="selected_class" name="selected_class" class="form-control">
                                        <option value="">Sélectionner une classe</option>
                                        <?php foreach ($classes as $class): ?>
                                            <option value="<?php echo $class['IdClasse']; ?>" <?php echo ($selectedClass == $class['IdClasse']) ? 'selected' : ''; ?>>
                                                <?php echo $class['LibelleClasse']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="date_paiement" class="form-label">
                                        <i class="fas fa-calendar-alt"></i> Choisir une date :
                                    </label>
                                    <input type="date" id="date_paiement" name="date_paiement" value="<?php echo $datePaiement; ?>" class="form-control">
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary mt-2">Afficher les impayés</button>
                            </div>
                        </form>

                        <div class="row">
                            <?php if (count($impayesParClasse) > 0): ?>
                                <?php foreach ($impayesParClasse as $classe => $data): ?>
                                    <div class="col-12 mb-4">
                                        <div class="card" style="border:2px solid #0d6efd">
                                            <div class="card-header d-flex bg-primary" style="justify-content:center;" id="filtreON">
                                                <h5 class="text-white"><?php echo $classe; ?> (Total Dues: <?php echo number_format($data['totalDues'], 2) . " F"; ?>)</h5>
                                            </div>
                                            <div class="card-body">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Nom</th>
                                                            <th>Prénom</th>
                                                            <th>Total Payé</th>
                                                            <th>Echéance</th>
                                                            <th>Reste</th>
                                                            <th>Statut</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $tt=0; ?>
                                                        <?php foreach ($data['apprenants'] as $apprenant): ?>
                                                        <?php  $tt=$tt+ ($apprenant['montantDues'] - $apprenant['totalPaye']); ?>
                                                            <tr>
                                                                <td><?php echo $apprenant['nom']; ?></td>
                                                                <td><?php echo $apprenant['prenom']; ?></td>
                                                                <td><?php echo number_format($apprenant['totalPaye'], 0, '.', '.') . " F"; ?></td>
                                                                <td><?php echo number_format($apprenant['montantDues'], 0, '.', '.') . " F"; ?></td>
                                                                <td><?php echo $apprenant['montantDues'] - $apprenant['totalPaye']. " F"; ?></td>
                                                                <td class="bg-warning fw-bold"><?php echo $apprenant['moratoire']; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td >Total</td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><?= $tt ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="card" style="border:2px solid #0d6efd; text-align: center;">
                                            <div class="card-header bg-primary">
                                                <h5 class="text-white">Récapitulatif des Montants Dus</h5>
                                            </div>
                                            <div class="card-body">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Classe</th>
                                                            <th>Total Dues</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($impayesParClasse as $classe => $data): ?>
                                                            <tr>
                                                                <td><?php echo $classe; ?></td>
                                                                <td><?php echo number_format($data['totalDues'], 2) . " F"; ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                    <div class="col-12">
                                        <a href="modules/generate_pdf.php?class=<?php echo $classe; ?>&date=<?php echo $datePaiement; ?>" target="_blank" class="btn btn-success mt-2">
                                            <i class="fas fa-file-pdf"></i> Télécharger en PDF
                                        </a>
                                    </div>

                            <?php else: ?>
                                <p>Aucun impayé trouvé.</p>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require "footer.php"; ?>
