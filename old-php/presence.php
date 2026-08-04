<?php 
require "header.php"; 
$headerMenu1 = "Presence"; 
$headerMenu2 = "Marquer"; 
require "headerMenu.php"; 
$idY= $_SESSION['currentY_ID_SETTINGS'];

$classeId = 5;

// Requête pour les statistiques d'aujourd'hui
$stmt = $db->prepare("
    SELECT 
        DATE(p.date) AS DatePresence,
        a.SexeApprenant,
        COUNT(DISTINCT i.IdInscription) AS eff,
        COUNT(DISTINCT CASE WHEN i.Etat = 'abandon' THEN i.IdInscription END) AS abd,     
        SUM(CASE WHEN p.matin = 1 THEN 1 ELSE 0 END) AS Presents_Matin,
        SUM(CASE WHEN p.matin = 0 THEN 1 ELSE 0 END) AS Absents_Matin,
        SUM(CASE WHEN p.soir = 1 THEN 1 ELSE 0 END) AS Presents_Soir,
        SUM(CASE WHEN p.soir = 0 THEN 1 ELSE 0 END) AS Absents_Soir
    FROM 
        presences p
    INNER JOIN 
        inscription i ON p.id_inscription = i.IdInscription
    INNER JOIN 
        apprenants a ON a.IdApprenant = i.IdApprenant
    WHERE 
        DATE(p.date) = CURDATE() 
        AND i.IdClasse = :classeId
        AND i.AnneeScolaire= '$idY'
    GROUP BY 
        a.SexeApprenant
");

// Lier le paramètre pour sécuriser la requête
$stmt->bindParam(':classeId', $classeId, PDO::PARAM_INT);

// Exécuter la requête
$stmt->execute();


$stmt->execute();
$stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Initialiser les totaux pour aujourd'hui
$totaux = [];

// Remplir les totaux par jour
foreach ($stats as $stat) {
    $date = $stat['DatePresence'];
    $sexe = $stat['SexeApprenant'];

    if (!isset($totaux[$date])) {
        $totaux[$date] = 
        [
        'G' => ['Presents' => 0, 'Absents' => 0, 'Abandons' => 0], 
        'F' => ['Presents' => 0, 'Absents' => 0, 'Abandons' => 0]
        ];
    }

    if ($sexe === 'M') {
        $totaux[$date]['G']['Presents'] += $stat['Presents_Matin'] + $stat['Presents_Soir'];
        $totaux[$date]['G']['Absents'] += $stat['Absents_Matin'] + $stat['Absents_Soir'];
        if ($stat['abd'] > 0) { // On suppose que 'abd' correspond au nombre d'abandons
            $totaux[$date]['G']['Abandons'] += $stat['abd'];
        }
    } else {
        $totaux[$date]['F']['Presents'] += $stat['Presents_Matin'] + $stat['Presents_Soir'];
        $totaux[$date]['F']['Absents'] += $stat['Absents_Matin'] + $stat['Absents_Soir'];
        if ($stat['abd'] > 0) { // On suppose que 'abd' correspond au nombre d'abandons
            $totaux[$date]['F']['Abandons'] += $stat['abd'];
        }
    }
}

// Requête pour les statistiques depuis la rentrée
$stmt_rentree = $db->prepare("
    SELECT 
        DATE(p.date) AS DatePresence,
        a.SexeApprenant,
        COUNT(DISTINCT i.IdInscription) AS eff,
        COUNT(DISTINCT CASE WHEN i.Etat = 'abandon' THEN i.IdInscription END) AS abd,
        SUM(CASE WHEN p.matin = 1 THEN 1 ELSE 0 END) AS Presents_Matin,
        SUM(CASE WHEN p.matin = 0 THEN 1 ELSE 0 END) AS Absents_Matin,
        SUM(CASE WHEN p.soir = 1 THEN 1 ELSE 0 END) AS Presents_Soir,
        SUM(CASE WHEN p.soir = 0 THEN 1 ELSE 0 END) AS Absents_Soir
    FROM 
        presences p
    JOIN 
        inscription i ON p.id_inscription = i.IdInscription AND i.IdClasse = :classeId
    JOIN 
        apprenants a ON a.IdApprenant = i.IdApprenant
    WHERE 
        p.date >= '2023-09-01'  -- Remplacer par la date de rentrée effective si nécessaire
        AND i.IdClasse = :classeId
        AND i.AnneeScolaire= '$idY'        
    GROUP BY 
        a.SexeApprenant
");
$stmt_rentree->bindParam(':classeId', $classeId, PDO::PARAM_INT);
$stmt_rentree->execute();
$stats_rentree = $stmt_rentree->fetchAll(PDO::FETCH_ASSOC);

// Initialiser les totaux pour la rentrée
$totaux_rentree = [];

// Remplir les totaux par jour depuis la rentrée
foreach ($stats_rentree as $stat) {
    $date = $stat['DatePresence'];
    $sexe = $stat['SexeApprenant'];

    if (!isset($totaux_rentree[$date])) {
        $totaux_rentree[$date] = [
        'G' => ['Presents' => 0, 'Absents' => 0, 'Abandons' => 0], 
        'F' => ['Presents' => 0, 'Absents' => 0, 'Abandons' => 0]];
    }

    if ($sexe === 'M') {
        $totaux_rentree[$date]['G']['Presents'] += $stat['Presents_Matin'] + $stat['Presents_Soir'];
        $totaux_rentree[$date]['G']['Absents'] += $stat['Absents_Matin'] + $stat['Absents_Soir'];
        if ($stat['abd'] > 0) { // On suppose que 'abd' correspond au nombre d'abandons
            $totaux_rentree[$date]['G']['Abandons'] += $stat['abd'];
        }
    } else {
        $totaux_rentree[$date]['F']['Presents'] += $stat['Presents_Matin'] + $stat['Presents_Soir'];
        $totaux_rentree[$date]['F']['Absents'] += $stat['Absents_Matin'] + $stat['Absents_Soir'];
        if ($stat['abd'] > 0) { // On suppose que 'abd' correspond au nombre d'abandons
            $totaux_rentree[$date]['F']['Abandons'] += $stat['abd'];
        }
    }
}



/*
// Requête pour les statistiques d'un enfant'
$idI='';
$stmt_std= $db-> prepare (

   "SELECT 
   SUM(CASE WHEN p.matin = 1 THEN 1 ELSE 0 END) AS Presents_Matin,
   SUM(CASE WHEN p.matin = 0 THEN 1 ELSE 0 END) AS Absents_Matin,
   SUM(CASE WHEN p.soir = 1 THEN 1 ELSE 0 END) AS Presents_Soir,
   SUM(CASE WHEN p.soir = 0 THEN 1 ELSE 0 END) AS Absents_Soir
FROM 
   presences p
WHERE 
   id_inscription =  22;"
);

$stmt_std->execute();
$stats_std = $stmt_std->fetchAll(PDO::FETCH_ASSOC);

*/




// Vérifier si les paramètres sont définis dans la requête
$dateDebut = isset($_POST['date_debut']) && $_POST['date_debut'] !== '' ? $_POST['date_debut'] : '1900-01-01'; // Utiliser une date par défaut si vide
$dateFin = isset($_POST['date_fin']) && $_POST['date_fin'] !== '' ? $_POST['date_fin'] : date('Y-m-d'); // Utiliser la date actuelle si vide
$apprenantId = isset($_POST['std']) ? $_POST['std'] : '';

// Requête SQL modifiée pour récupérer les présences selon la plage de dates et l'apprenant sélectionné
$stmt_std = $db->prepare("
    SELECT 
        SUM(CASE WHEN p.matin = 1 THEN 1 ELSE 0 END) AS Presents_Matin,
        SUM(CASE WHEN p.matin = 0 THEN 1 ELSE 0 END) AS Absents_Matin,
        SUM(CASE WHEN p.soir = 1 THEN 1 ELSE 0 END) AS Presents_Soir,
        SUM(CASE WHEN p.soir = 0 THEN 1 ELSE 0 END) AS Absents_Soir,
        a.NomApprenant,a.PrenomApprenant
    FROM 
        presences p
    LEFT JOIN inscription i 
    ON i.IdInscription=p.id_inscription
    LEFT JOIN apprenants a
    ON i.IdApprenant = a.IdApprenant
    WHERE 
        p.id_inscription = :apprenantId
        AND p.date BETWEEN :dateDebut AND :dateFin
");

// Lier les paramètres pour la requête SQL
$stmt_std->bindParam(':apprenantId', $apprenantId, PDO::PARAM_INT);
$stmt_std->bindParam(':dateDebut', $dateDebut, PDO::PARAM_STR);
$stmt_std->bindParam(':dateFin', $dateFin, PDO::PARAM_STR);

// Exécuter la requête
$stmt_std->execute();
$stats_std = $stmt_std->fetchAll(PDO::FETCH_ASSOC);



?>



























<div class="row d-flex justify-content-center m-2">
    <div class="col-md-8">
        <form action="creerApprenant.php" method="POST">
            <div class="card table-responsive cardPresence" style="width: 100%; border:2px solid #0d6efd;">
                <div class="card-header text-center d-flex bg-primary justify-content-center" style="letter-spacing:3px;">
                    <span class="card-title text-white">PRESENCE</span>
                </div>
                <div class="card-body">
                    <form id="presence-form" class="mb-4 mb-2">
                        <div class="form-group row align-items-end">
                            <div class="col-md-4 mb-2">
                                <input type="date" class="form-control" id="date" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <select class="form-control" id="classeLIST" name="classeId" required>
                                    <!-- Options des classes seront chargées par AJAX -->
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <button type="button" class="btn btn-primary" id="load-apprenants">Charger les apprenants</button>
                            </div>
                        </div>
                    </form>
                    
                    <div id="apprenants-list" class="mt-4"></div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-success btn-lg w-25" id="save-presence" style="display:none;">Sauvegarder</button>
                    </div>
                </div>                                                                                                            
            </div>
        </form>
    </div>




























    <div class="col-md-4">
        <div class="card table-responsive" style="border:2px solid #0d6efd;">
            <div class="card-header d-flex justify-content-center bg-primary" style="letter-spacing:3px;">
                    <span class="card-title text-white">AUJOURD'HUI</span>
            </div>
            <div class="card-body">
                <table class="table table-primary text-center">
                    <thead>
                        <tr>
                            <th class="bg-white border-white"></th>
                            <th class="bg-primary text-white">P</th>
                            <th class="bg-primary text-white">Abs</th>
                            <th class="bg-primary text-white">Abd</th>
                            <th class="bg-primary text-white">Tot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Afficher les totaux journaliers
                        foreach ($totaux as $date => $data): 
                        ?>
                        <tr>
                            <td class="bg-primary text-white">G</td>
                            <td><?php echo $data['G']['Presents']; ?></td>
                            <td><?php echo $data['G']['Absents']; ?></td>
                            <td><?php echo $data['G']['Abandons']; ?></td>
                            <td class="table-success"><?php echo $data['G']['Presents'] + $data['G']['Absents']; ?></td>
                        </tr>
                        <tr>
                            <td class="bg-primary text-white">F</td>
                            <td><?php echo $data['F']['Presents']; ?></td>
                            <td><?php echo $data['F']['Absents']; ?></td>
                            <td><?php echo $data['G']['Abandons']; ?></td>
                            <td class="table-success"><?php echo $data['F']['Presents'] + $data['F']['Absents']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-success">
                            <td class="bg-primary text-white">Total</td>
                            <td>
                                <?php 
                                $totalPresents = 0;
                                $totalAbsents = 0;
                                $totalAbandons = 0;
                                foreach ($totaux as $data) {
                                    $totalPresents += $data['G']['Presents'] + $data['F']['Presents'];
                                    $totalAbsents += $data['G']['Absents'] + $data['F']['Absents'];
                                    $totalAbandons += $data['G']['Abandons'] + $data['F']['Abandons'];
                                }
                                echo $totalPresents; 
                                ?>
                            </td>
                            <td>
                                <?php 
                                echo $totalAbsents;                 
                                ?>
                            </td>
                            <td><?php echo $totalAbandons;?></td>
                            <td>
                                <?php 
                                echo $totalPresents + $totalAbsents + $totalAbandons;; 
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <a href="presence.php"><i class="fas fa-sync text-primary text-center" style="font-size:15px"></i>
                    <em style="font-size:15px">(Cliquer pour Actualiser)</em>
                </a>
            </div>
        </div>
    </div>


























    <div class="col-md-12 mt-5">
        <div class="card table-responsive" style="border:2px solid #0d6efd;">
            <div class="card-header d-flex justify-content-center bg-primary" style="letter-spacing:3px;">
                <span class="card-title text-white">STATISTIQUES DEPUIS LA RENTREE</span>
            </div>
            <div class="card-body">
                <table class="table table-primary text-center">
                    <thead>
                        <tr>
                            <th class="bg-white border-white"></th>
                            <th class="bg-primary text-white">P</th>
                            <th class="bg-primary text-white">Abs</th>
                            <th class="bg-primary text-white">Abd</th>
                            <th class="bg-primary text-white">Tot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Afficher les totaux depuis la rentrée
                        foreach ($totaux_rentree as $date => $data): 
                        ?>
                        <tr>
                            <td class="bg-primary text-white">G</td>
                            <td><?php echo $data['G']['Presents']; ?></td>
                            <td><?php echo $data['G']['Absents']; ?></td>
                            <td><?php echo $data['G']['Abandons'];?></td>
                            <td class="table-success"><?php echo $data['G']['Presents'] + $data['G']['Absents'] + $data['G']['Abandons']; ?></td>
                        </tr>
                        <tr>
                            <td class="bg-primary text-white">F</td>
                            <td><?php echo $data['F']['Presents']; ?></td>
                            <td><?php echo $data['F']['Absents']; ?></td>
                            <td><?php echo $data['F']['Abandons']; ?></td>
                            <td class="table-success"><?php echo $data['F']['Presents'] + $data['F']['Absents'] + $data['F']['Abandons']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-success">
                            <td class="bg-primary text-white">Total</td>
                            <td>
                                <?php 
                                $totalPresentsRentree = 0;
                                $totalAbsentsRentree = 0;
                                $totalAbandonsRentree=0;
                                foreach ($totaux_rentree as $data) {
                                    $totalPresentsRentree += $data['G']['Presents'] + $data['F']['Presents'];
                                    $totalAbsentsRentree += $data['G']['Absents'] + $data['F']['Absents'];
                                    $totalAbandonsRentree += $data['G']['Abandons'] + $data['F']['Abandons'];
                                }
                                echo $totalPresentsRentree; 
                                ?>
                            </td>
                            <td>
                                <?php 
                                echo $totalAbsentsRentree;                 
                                ?>
                            </td>
                            <td><?php echo $totalAbandonsRentree; ?></td>
                            <td>
                                <?php 
                                echo $totalPresentsRentree + $totalAbsentsRentree + $totalAbandonsRentree; 
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>















<div class="col-md-12 mt-5">
    <div class="card table-responsive" style="border:2px solid #0d6efd;">
        <div class="card-header d-flex justify-content-center bg-primary" style="letter-spacing:3px;">
            <span class="card-title text-white">STATISTIQUES D'UN ENFANT</span>
        </div>

        <div class="card-body">
            <!-- Formulaire de recherche centré -->
            <form action="" class="w-100 mt-3 mb-3" method="POST">
                <div class="row justify-content-center">
                    <!-- Sélectionner l'apprenant -->
                    <div class="col-12 col-md-3 mb-3">
                        <label for="std">Sélectionner l'apprenant</label>
                        <select name="std" id="std" class="form-control" required>
                            <option value="">Sélectionner un apprenant</option>
                            <?php foreach ($apprenantsDefault as $appr) { ?>
                                <option value="<?= $appr['IdInscription'] ?>" <?= (isset($_GET['apprenantt']) && $_GET['apprenantt'] == $appr['IdInscription']) ? 'selected' : '' ?>>
                                    <?= $appr['NomApprenant'] . ' ' . $appr['PrenomApprenant'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Date de début -->
                    <div class="col-12 col-md-3 mb-3">
                        <label for="date_debut">Date de début</label>
                        <input type="date" name="date_debut" id="date_debut" class="form-control" required value="<?= isset($_POST['date_debut']) ? $_POST['date_debut'] : '' ?>">
                    </div>

                    <!-- Date de fin -->
                    <div class="col-12 col-md-3 mb-3">
                        <label for="date_fin">Date de fin</label>
                        <input type="date" name="date_fin" id="date_fin" class="form-control" required value="<?= isset($_POST['date_fin']) ? $_POST['date_fin'] : '' ?>">
                    </div>

                    <!-- Bouton de recherche -->
                    <div class="col-12 mt-1 mb-5 text-center">
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </div>
                </div>
            </form>

            <!-- Tableau des résultats -->
            <!-- Tableau des résultats -->
                <table class="table table-bordered table-striped text-center">
                    <thead>
                    <tr class="text-center ">
                      <th></th>
                      <th colspan="5" class="table-success">
                      <?php if (!empty($stats_std)) { 
                          foreach ($stats_std as $std) : ?>
                        <strong><?= $std['NomApprenant'].' '.$std['PrenomApprenant'] ?></strong>
                      <?php endforeach  ?> <?php } ?>
                      </th>
                    </tr>
                        <tr>
                            <th class="bg-white border-white"></th>
                            <th class="bg-primary text-white">P Matin</th>
                            <th class="bg-primary text-white">P Soir</th>
                            <th class="bg-primary text-white">A Matin</th>
                            <th class="bg-primary text-white">A Soir</th>
                            <th class="bg-primary text-white">Tot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($stats_std)) {
                            foreach ($stats_std as $std) :
                                $totalPresences = $std['Presents_Matin'] + $std['Presents_Soir'];
                                $totalAbsences = $std['Absents_Matin'] + $std['Absents_Soir'];
                                $total = $totalPresences + $totalAbsences;

                                $pourcentagePresence = $total > 0 ? ($totalPresences / $total) * 100 : 0;
                                $pourcentageAbsence = $total > 0 ? ($totalAbsences / $total) * 100 : 0;
                        ?>
                        <tr>
                            <td>Stats</td>
                            <td><?= $std['Presents_Matin'] ?></td>
                            <td><?= $std['Presents_Soir'] ?></td>
                            <td><?= $std['Absents_Matin'] ?></td>
                            <td><?= $std['Absents_Soir'] ?></td>
                            <td><?= $total ?></td>
                        </tr>
                        <tr>
                            <td colspan="6" rowspan="2">
                                <div class="progress border-0">  
                                    <div class="progress-bar bg-success progress-bar-striped progress-bar-animated presence" role="progressbar" style="width: <?= $pourcentagePresence ?>%;" aria-valuenow="<?= $pourcentagePresence ?>" aria-valuemin="0" aria-valuemax="100">  
                                        <?= $totalPresences . ' PRESENCES - ' . round($pourcentagePresence) . '%' ?>  
                                    </div>  
                                    <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated absence border-0" role="progressbar" style="width: <?= $pourcentageAbsence ?>%;" aria-valuenow="<?= $pourcentageAbsence ?>" aria-valuemin="0" aria-valuemax="100">  
                                        <?= $totalAbsences . ' ABSENCES - ' . round($pourcentageAbsence) . '%' ?>  
                                    </div>  
                                </div>
                            </td>
                        </tr>
                        <?php
                            endforeach;
                        } else {
                            echo "<tr><td colspan='6'>Aucun résultat trouvé pour cette période.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
        </div>
    </div>
</div>







</div>






































<script>
//////////////////////////////////////////////// PRESENCE /////////////////////////////////////////////////////////

$(document).ready(function () {
const apprenantSelectAbd = new Choices('#std', {
    placeholderValue: 'Sélectionner un apprenant',
    noResultsText: 'Aucun résultat trouvé',
    shouldSort: false,
    searchEnabled: true,
    searchResultLimit: 10
});
});




$(document).ready(function () {
    // Charger les classes
    $.ajax({
        url: 'modules/ajax/get_classes.php',
        method: 'GET',
        success: function(data) {
            const classes = JSON.parse(data);
            classes.forEach(classe => {
                $('#classeLIST').append(`<option value="${classe.IdClasse}">${classe.LibelleClasse}</option>`);
            });
        }
    });

    // Définir la date par défaut sur aujourd'hui
    const today = new Date().toISOString().split('T')[0];
    $('#date').val(today);

    // Charger les apprenants
    $('#load-apprenants').click(function() {
        const date = $('#date').val();
        const classeId = $('#classeLIST').val();

        $.ajax({
            url: 'modules/ajax/getApprenants.php',
            method: 'POST',
            data: { date: date, classeId: classeId },
            success: function(data) {
                $('#apprenants-list').html(data);
                document.getElementById('save-presence').style.display = 'block';
            }
        });
    });
});

$(document).ready(function() {
    // Vérifiez l'état initial des inputs
    $('.presence-matin, .presence-soir').each(function() {
        const $checkbox = $(this);
        const $motifInput = $checkbox.hasClass('presence-matin') ? 
            $('.motif-matin[data-id="' + $checkbox.data('id') + '"]') : 
            $('.motif-soir[data-id="' + $checkbox.data('id') + '"]');
        
        // Désactiver ou activer l'input selon l'état du checkbox
        $motifInput.prop('disabled', $checkbox.is(':checked'));
    });

    // Écouteur pour le changement des checkboxes
    $(document).on('change', '.presence-matin, .presence-soir', function() {
        const $checkbox = $(this);
        const $motifInput = $checkbox.hasClass('presence-matin') ? 
            $('.motif-matin[data-id="' + $checkbox.data('id') + '"]') : 
            $('.motif-soir[data-id="' + $checkbox.data('id') + '"]');
        
        // Activer ou désactiver le champ de texte
        if ($checkbox.is(':checked')) {
            $motifInput.prop('disabled', true);
        } else {
            $motifInput.prop('disabled', false);
        }
    });
});

$('#save-presence').click(function() {  
    const apprenants = [];  
    const classe_id = $('#classeLIST').val(); // Récupérer la valeur de la classe sélectionnée  

    $('#apprenants-list tr').each(function() {  
        const id = $(this).find('.presence-matin, .presence-soir').data('id');  

        // Vérifie que l'ID est défini
        if (id !== undefined && id !== '') {
            const presenceMatin = $(this).find('.presence-matin').is(':checked');  
            const presenceSoir = $(this).find('.presence-soir').is(':checked');  
            const motifMatin = $(this).find('.motif-matin').val() || '';  
            const motifSoir = $(this).find('.motif-soir').val() || '';

            apprenants[id] = {  
                presence_matin: presenceMatin,  
                motif_matin: motifMatin,  
                presence_soir: presenceSoir,  
                motif_soir: motifSoir  
            };  
        }
    });  

    const filteredApprenants = Object.fromEntries(
        Object.entries(apprenants).filter(([key, value]) => typeof value === 'object' && value !== null)
    );

    // Envoyer les données au serveur  
    $.ajax({  
        url: 'modules/save/save_presence.php',  
        method: 'POST',  
        data: {  
            date: $('#date').val(),  
            classe_id: classe_id,  
            apprenants: filteredApprenants  
        },  
        success: function(response) {  
            const result = JSON.parse(response);  
            if (result.success) {  
                alert('Présences sauvegardées avec succès !');  
                $('#apprenants-list').empty();  
            } else {  
                alert('Erreur lors de la sauvegarde des présences.');  
            }  
        },  
        error: function() {  
            alert('Erreur de connexion au serveur.');  
        }  
    });  
});





//***************************************************************************************************************** */
/*
document.addEventListener('DOMContentLoaded', function() {
    // Fonction pour activer ou désactiver les champs de texte
    function toggleInput(checkbox, input) {
        input.disabled = checkbox.checked;
    }

    // Sélectionner toutes les cases à cocher et les champs de texte
    const presenceMatinCheckboxes = document.querySelectorAll('.presence-matin');
    const motifMatinInputs = document.querySelectorAll('.motif-matin');
    const presenceSoirCheckboxes = document.querySelectorAll('.presence-soir');
    const motifSoirInputs = document.querySelectorAll('.motif-soir');

    // Ajouter des écouteurs d'événements pour les checkboxes Matin
    presenceMatinCheckboxes.forEach((checkbox, index) => {
        checkbox.addEventListener('change', function() {
            toggleInput(checkbox, motifMatinInputs[index]);
        });
        // Initialiser l'état au chargement
        toggleInput(checkbox, motifMatinInputs[index]);
    });

    // Ajouter des écouteurs d'événements pour les checkboxes Soir
    presenceSoirCheckboxes.forEach((checkbox, index) => {
        checkbox.addEventListener('change', function() {
            toggleInput(checkbox, motifSoirInputs[index]);
        });
        // Initialiser l'état au chargement
        toggleInput(checkbox, motifSoirInputs[index]);
    });
});





        <div class="col-md-7">
            <div class="card" style="border:2px solid #0d6efd">
                <div class="card-header d-flex bg-primary" style="justify-content:center;" id="filtreON">
                    <h5 class="text-white">// ici le titre </h5>
                </div>
                <div class="card-body">
                    
                </div>
            </div>
        </div>
*/
//***************************************************************************************************************** */

</script>

<?php require "footer.php" ?>
