<?php
$idY = $_SESSION['currentY_ID_SETTINGS'];
try {
    $queryNiveaux = $db->query("SELECT * FROM niveaux");
    $niveaux = $queryNiveaux->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $niveaux = [];
}

try {
    $queryTypesPaiement = $db->query("SELECT * FROM TypePaiement");
    $typesPaiement = $queryTypesPaiement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $typesPaiement = [];
}

$state = "";
$dateDuJour = date('Y-m-d');

//LISTE DES APPRENANTS

$apprenantsDefault = $db->query("
SELECT i.IdInscription, a.NomApprenant, i.AnneeScolaire, a.PrenomApprenant, c.IdNiveau, c.LibelleClasse
FROM apprenants a
JOIN inscription i ON a.IdApprenant = i.IdApprenant
JOIN classes c ON i.IdClasse = c.IdClasse
WHERE AnneeScolaire= '$idY'
")->fetchAll(PDO::FETCH_ASSOC);


//STATISTIQUE DES PAYEMENT JOUR P ACCUEIL
$payJour = $db->query("
SELECT 
    t.IdTypePaiement,
    t.LibelleTypePaiement, 
    SUM(p.MontantPaye) AS MontantTotal, 
    p.AnneeScolaire
FROM paiement p
JOIN typepaiement t ON p.IdTypePaiement = t.IdTypePaiement
WHERE p.AnneeScolaire = '$idY'
  AND (DATE(p.DateSaisie) = CURDATE() 
       OR DATE(p.DatePaiement) = CURDATE())
GROUP BY 
    t.IdTypePaiement,
    t.LibelleTypePaiement,
    p.AnneeScolaire;
")->fetchAll(PDO::FETCH_ASSOC);


// STATISTIQUE DES PAYEMENTS MOIS P ACCUEIL
$payMens = $db->query("
    SELECT t.LibelleTypePaiement, SUM(p.MontantPaye) AS MontantTotal, p.AnneeScolaire
    FROM paiement p
    JOIN typepaiement t ON p.IdTypePaiement = t.IdTypePaiement
    WHERE MONTH(p.DatePaiement) = MONTH(CURDATE()) 
      AND YEAR(p.DatePaiement) = YEAR(CURDATE())
      AND p.IdTypePaiement IN (1, 2) AND AnneeScolaire='$idY'
    GROUP BY t.LibelleTypePaiement;
")->fetchAll(PDO::FETCH_ASSOC);
?>

















<div class="col-12">
<div class="row">
    <!-- Formulaire de paiement -->
    <div class="col-12 col-md-7">
        <form id="paiementForm" action="modules/process_paiement.php" method="POST">
            <div class="card" style="border:2px solid #0d6efd">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary">
                    <h5 class="text-white text-center flex-grow-1">PAYEMENT</h5>
                    <button class="btn btn-white btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#moratoireModal">
                        <i class="fas fa-clock"></i> Moratoire
                    </button>
                </div>

                <!-- Messages d'alerte -->
                <span>
                    <?php if (isset($_GET['alert'])) { 
                        $alert = htmlspecialchars($_GET['alert']);
                        echo "<h6 class='text-center fw-bold text-danger'>$alert</h6>"; 
                    } elseif (isset($_GET['alertSuccess'])) {
                        $alert = htmlspecialchars($_GET['alertSuccess']);
                        echo "<h6 class='text-center fw-bold text-success'>$alert</h6>"; 
                    } ?>
                </span>

                <!-- Corps du formulaire -->
                <div class="card-body">
                    <!-- Date de saisie et date de paiement -->
                    <div class="form-group row">
                        <div class="col-12 col-md-6">
                            <label for="dateSaisie">Date de Saisie</label>
                            <input type="date" name="dateSaisie" value="<?php echo $dateDuJour; ?>" id="dateSaisie" class="form-control" readonly>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="date">Date de Paiement</label>
                            <input type="date" name="date" value="<?php echo $dateDuJour; ?>" id="date" class="form-control" required>
                        </div>
                    </div>

                    <!-- Paiement Multiple avec toggle -->
                    <div class="form-group d-flex align-items-center justify-content-between border p-3 rounded mb-3">
                        <label for="multiPaiement" class="d-flex align-items-center mb-0">
                            <h3 class="btn btn-primary custom-btn mb-0">
                                Paiement multiple
                                <input type="checkbox" id="multiPaiement" name="multiPaiement" 
                                    <?php echo (isset($_GET['multiPaiement']) && $_GET['multiPaiement'] == 'on') ? 'checked' : ''; ?>
                                    class="d-none">
                            </h3>
                        </label>
                        <!-- Nouveau toggle avec texte avant et après -->
                        <div class="d-flex align-items-center border-primary p-2 gap-2" style="background-color:#FFFFEF">
                        <!-- Champ caché pour l'état de l'apprenant -->
                            <input type="hidden" id="modeAncien" name="modeAncien" value="">
                            <button type="button" class="mb-0 mr-3 w-50 btn fw-bold" id="state1" style="background-color:#FFFFEF">An</button>
                            <button type="button" class="mb-0 mr-3 w-50 btn fw-bold" id="state" style="background-color:#FFFFEF">Nou</button>                            
                            <label class="toggle">
                                <input type="checkbox" id="multiPaiementCheckbox" name="modePaiement" disabled>
                                <!--<span class="slider"></span>-->
                            </label>
                        </div>
                    </div>

                    <!-- Sélection de l'apprenant -->
                    <div class="form-group mb-3">
                        <label for="apprenant">SELECTIONNER UN APPRENANT</label>
                        <select id="apprenant" name="apprenant" class="form-control border-dark rounded" required onchange="checkStatutApprenant()">
                          
                        <?php foreach ($apprenantsDefault as $appr): ?>
                                <option value="<?= $appr['IdInscription'] ?>" <?= (isset($_GET['apprenantt']) && $_GET['apprenantt'] == $appr['IdInscription']) ? 'selected' : '' ?>>
                                    <?= $appr['NomApprenant'] . ' ' . $appr['PrenomApprenant'] . ' ' . $appr['LibelleClasse'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Paiement unique et Paiement multiple -->
                    <div id="paiementUnique" class="paiement-mode mb-3">
                        <div class="form-group">
                            <label for="montant">Montant</label>
                            <input type="number" id="montant" name="montant" class="form-control" placeholder="Montant" value="0">
                        </div>

                        <div class="form-group border border-dark rounded mb-2" style="background-color:#FFFFEF">
                            <label>Sélectionner un type de paiement :</label><br>
                            <?php foreach ($typesPaiement as $index => $type): ?>
                                <div class="form-check" style="display: inline-block; ">
                                    <input type="radio" id="typePaiement<?= $type['IdTypePaiement'] ?>" name="typePaiement" value="<?= htmlspecialchars($type['IdTypePaiement']) ?>" class="form-check-input" <?= $type['IdTypePaiement'] == 1 ? 'checked' : '' ?> required>
                                    <label class="form-check-label" for="typePaiement<?= $type['IdTypePaiement'] ?>">
                                        <?= htmlspecialchars($type['LibelleTypePaiement']) ?>
                                    </label>
                                </div>
                                <?php if (($index + 1) % 4 == 0): ?>
                                    <br>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div id="paiementMultiple" class="paiement-mode" style="display: none;">
                        <div id="typesPaiementMultiples" class="row border" style="background-color:#FFFFEF">
                            <?php foreach ($typesPaiement as $type): ?>
                                <div class="col-12 col-sm-6 col-md-4 mb-3">
                                    <div class="form-group">
                                        <label for="montant_<?= $type['IdTypePaiement'] ?>"></label>
                                        <input type="number" 
                                            id="montant_<?= $type['IdTypePaiement'] ?>" 
                                            name="montant_<?= $type['IdTypePaiement'] ?>" 
                                            class="form-control <?= ($type['IdTypePaiement'] == 1 || $type['IdTypePaiement'] == 2) ? 'border border-primary' : '' ?>" 
                                            placeholder="<?= $type['LibelleTypePaiement'] ?>">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>



                    <!-- Bouton de soumission -->
                    <div class="text-end">
                        <button type="submit" id="submitButton" class="btn btn-primary">Payer</button>
                    </div>

                </div>
            </div>
        </form>
    </div>





















 <!-- Carte des paiements -->
<div class="col-12 col-md-5">
 <!-- Total Journalière -->
<div class="card col-12 col-md-10 w-100" style="border:2px solid #0d6efd">
    <div class="card-header d-flex bg-primary" style="justify-content:center;">
        <h5 class="text-white">TOTAL JOURNALIER</h5>
    </div>
    <div class="card-body">
        <ul>
            <?php if (count($payJour) > 0): ?>
                <ul class="list-group">
                    <?php
                        $total = 0; // Initialiser la variable pour le total des paiements
                        foreach ($payJour as $paiement): 
                            $total += $paiement['MontantTotal']; // Ajouter le montant total à la somme
                    ?>
                        <li class="list-group-item fw-bold">
                            <?= $paiement['LibelleTypePaiement'] ?>: <?= number_format($paiement['MontantTotal'], 0, '.', '.') ?> FCFA
                        </li>
                    <?php endforeach; ?>
                </ul>

                <!-- Total affiché en bas de la liste -->
                <div class="mt-3 d-flex justify-content-between fs-4 card-footer text-dark" style="background-color:#FFFFEF">
                <strong>Total:</strong>
                <strong style="color:black;"><?= number_format($total, 0, '.', '.') ?> FCFA</strong>              
                </div>

            <?php else: ?>
                <h1 class="text-center" style="color:grey">RIEN ENCORE</h1>
            <?php endif; ?>
        </ul>
    </div>
</div>























                





<!-- Total Mensuel -->
<div class="card col-12 col-md-10 w-100" style="border:2px solid #0d6efd">
    <div class="card-header d-flex bg-primary" style="justify-content:center;">
        <h5 class="text-white">TOTAL MENSUEL (insc et scol)</h5>
    </div>
    <div class="card-body"> 
        <ul>
            <?php if (count($payMens) > 0): ?>
                <ul class="list-group">
                    <?php 
                    $totalMensuel = 0; // Initialiser le total mensuel
                    foreach ($payMens as $paiement): 
                        $totalMensuel += $paiement['MontantTotal']; // Ajouter chaque paiement au total mensuel
                    ?>
                        <li class='list-group-item fw-bold'>
                            <?= $paiement['LibelleTypePaiement'] ?>: <?= number_format($paiement['MontantTotal'], 0, '.', '.') ?> FCFA
                        </li>
                        <hr>
                    <?php endforeach; ?>
                </ul>
                <!-- Afficher le total mensuel -->
                <div class="mt-3 d-flex justify-content-between card-footer text-dark fs-4" style="background-color:#FFFFEF">
                <strong>Total Mensuel:</strong>
                <strong style="color:black;"><?= number_format($totalMensuel, 0, '.', '.') ?> FCFA</strong>              
                </div>
            <?php else: ?>
                <h1 class='text-center' style='color:grey'>RIEN ENCORE</h1>
            <?php endif; ?>
        </ul>
    </div>
</div>


</div>


























<div class="col-12">
    <div class="card" style="border:2px solid #0d6efd">
        <div class="card-header d-flex bg-primary" style="justify-content:center;" id="filtreON">
            <h5 class="text-white">LISTE DES PAYEMENTS</h5>
        </div>
        <div class="card-body">
        <div class="container mt-2">
            <form id="filtreForm" action="#filtreON" method="POST" class="row">
                <div class="form-group col-md-3">
                    <!--<label for="dateFiltre">Choisir date</label> -->
                    <input type="date" id="dateFiltre" name="dateFiltre" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>


                <div class="form-group col-md-3 align-items-end">
                    <div class="d-flex">
                        <select id="apprenanttFiltre" name="apprenantt" class="form-control border-dark rounded" required>
                            <option value="">Sélectionner un apprenant</option>
                            <?php foreach ($apprenantsDefault as $appr): ?>
                                <option value="<?= $appr['IdInscription'] ?>" <?= (isset($_GET['apprenantt']) && $_GET['apprenantt'] == $appr['IdInscription']) ? 'selected' : '' ?>>
                                    <?= $appr['NomApprenant'] . ' ' . $appr['PrenomApprenant'] . ' ' . $appr['LibelleClasse'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group col-md-3">
                    <select id="niveauFiltre" name="niveau" class="form-control">
                        <option value="">Toutes les classes</option>
                        <?php foreach ($niveaux as $niveau): ?>
                            <option value="<?= $niveau['IdNiveau'] ?>"><?= $niveau['Libelle'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <select id="typePaiementFiltre" name="typePaiement" class="form-control">
                        <option value="">Tous les types</option>
                        <?php foreach ($typesPaiement as $type): ?>
                            <option value="<?= $type['IdTypePaiement'] ?>"><?= $type['LibelleTypePaiement'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>

            <?php include_once "modules/ajax/interm.php"; ?>
            <div id="listePaiements" style="display:<?php if (isset($state)) { echo $state; } ?>" class="mt-4">
                <!-- Le contenu du tableau sera chargé via AJAX -->
            </div>
        </div>
    </div>
</div>



































<!-- Modal pour définir un moratoire -->
<div class="modal fade" id="moratoireModal" tabindex="-1" aria-labelledby="moratoireModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title" id="moratoireModalLabel">Définir un Moratoire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="moratoireForm" action="modules/save/save_moratoire.php" method="POST">
                    <div class="mb-3">
                        <label for="apprenantMoratoire" class="form-label">Sélectionner un Apprenant</label>
                        <select id="apprenantMoratoire" name="apprenant" class="form-control" required>
                            <option value="">Sélectionner un apprenant</option>
                            <?php foreach ($apprenantsDefault as $appr): ?>
                                <option value="<?= $appr['IdInscription'] ?>"><?= $appr['NomApprenant'] . ' ' . $appr['PrenomApprenant'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="dateLimite" class="form-label">Date Limite</label>
                        <input type="date" id="dateLimite" name="dateLimite" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="detailMoratoire" class="form-label">Détails du Moratoire</label>
                        <textarea id="detailMoratoire" name="detailMoratoire" class="form-control" required></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                    </div>
                </form>
                <hr>
                <h6 class="mt-3">Apprenants avec Moratoires Définis</h6>
                <div class="accordion" id="moratoireAccordion">
                    <?php
                       // Récupérer les apprenants avec moratoires
                        $queryMoratoires = $db->query("
                        SELECT m.IdMoratoire, a.NomApprenant, a.PrenomApprenant, c.LibelleClasse, m.DetailMoratoire, m.DateLimiteMoratoire
                        FROM Moratoire m
                        JOIN Inscription i ON m.IdInscription = i.IdInscription
                        JOIN apprenants a ON i.IdApprenant = a.IdApprenant
                        JOIN classes c ON i.IdClasse = c.IdClasse
                        ");
                        $moratoires = $queryMoratoires->fetchAll(PDO::FETCH_ASSOC);
                        $currentDate = date('Y-m-d'); // Obtenir la date actuelle

                    ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMoratoires" aria-expanded="false" aria-controls="collapseMoratoires">
                                Voir les Apprenants
                            </button>
                        </h2>
                        <div id="collapseMoratoires" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#moratoireAccordion">
                        <div class="accordion-body">
                            <?php if (!empty($moratoires)): ?>
                                <ul class="list-group">
                                    <?php foreach ($moratoires as $moratoire): ?>
                                        <?php if ($moratoire['DateLimiteMoratoire'] >= $currentDate): // Vérification de la date limite ?>
                                            <li class="list-group-item">
                                                <?= htmlspecialchars($moratoire['NomApprenant'] . ' ' . $moratoire['PrenomApprenant']) ?> - <?= htmlspecialchars($moratoire['LibelleClasse']) ?>
                                                <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#detailsMoratoire<?= $moratoire['IdMoratoire'] ?>" aria-expanded="false" aria-controls="detailsMoratoire<?= $moratoire['IdMoratoire'] ?>">
                                                    Détails
                                                </button>
                                                <div class="collapse" id="detailsMoratoire<?= $moratoire['IdMoratoire'] ?>">
                                                    <div class="mt-2">
                                                        <strong>Date Limite :</strong> <?= htmlspecialchars($moratoire['DateLimiteMoratoire']) ?><br>
                                                        <strong>Détails :</strong> <?= htmlspecialchars($moratoire['DetailMoratoire']) ?>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p>Aucun apprenant n'a de moratoire défini.</p>
                            <?php endif; ?>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




























<!--<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> -->

<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script> 

<script>


function checkStatutApprenant() {
    // Récupérer l'ID de l'apprenant sélectionné
    var apprenantId = document.getElementById('apprenant').value;

    // Récupérer l'élément toggle (checkbox)
    var toggleCheckbox = document.getElementById('multiPaiementCheckbox');
    var toggleCheckbox1 = document.getElementById('state');
    var toggleCheckbox2 = document.getElementById('state1');    
    
    if (apprenantId === "") {
        // Désactiver la bascule si aucun apprenant n'est sélectionné
        toggleCheckbox.disabled = true;
        toggleCheckbox.checked = false;  // Désactiver la bascule

        // Griser les champs
        toggleCheckbox1.style.opacity = 0.5;  // Griser
        toggleCheckbox1.style.pointerEvents = "none";  // Désactiver l'interaction
        toggleCheckbox2.style.opacity = 0.5;  // Griser
        toggleCheckbox2.style.pointerEvents = "none";  // Désactiver l'interaction
        
        return;  // Sortir de la fonction si aucun apprenant n'est sélectionné
    }

    // Activer la bascule maintenant qu'un apprenant est sélectionné
    toggleCheckbox.disabled = false;

    // Enlever le gris des champs
    toggleCheckbox1.style.opacity = 1;  // Réinitialiser l'opacité
    toggleCheckbox1.style.pointerEvents = "auto";  // Activer l'interaction
    toggleCheckbox2.style.opacity = 1;  // Réinitialiser l'opacité
    toggleCheckbox2.style.pointerEvents = "auto";  // Activer l'interaction

    // Envoyer une requête AJAX pour vérifier le statut de l'apprenant
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'modules/ajax/check_statut_apprenant.php?id=' + apprenantId, true);
    xhr.onload = function() {
        if (xhr.status == 200) {
            var response = JSON.parse(xhr.responseText);
            
            // Si l'apprenant est ancien, activer le toggle par défaut
            if (response.statut === 'ancien') {
                document.getElementById('modeAncien').value = 'ancien'; // Mettre à jour la valeur du champ caché
                toggleCheckbox.checked = true; // Cocher la bascule

                // Griser les champs appropriés
                toggleCheckbox1.style.opacity = 0.5;  // Griser
                toggleCheckbox1.style.pointerEvents = "none";  // Désactiver l'interaction
                toggleCheckbox2.style.color = "green";                

                toggleCheckbox2.style.opacity = 1;  // Réinitialiser l'opacité de l'autre champ
                toggleCheckbox2.style.pointerEvents = "auto";  // Activer l'interaction de l'autre champ
            } else {
                document.getElementById('modeAncien').value = ''; // Réinitialiser le champ caché
                toggleCheckbox.checked = false; // Décocher la bascule

                // Griser les champs appropriés
                toggleCheckbox1.style.opacity = 1;  // Réinitialiser l'opacité
                toggleCheckbox1.style.pointerEvents = "auto";  // Activer l'interaction

                toggleCheckbox2.style.opacity = 0.5;  // Griser
                toggleCheckbox2.style.pointerEvents = "none";  // Désactiver l'interaction
                toggleCheckbox1.style.color = "green";                                
            }
        }
    };
    xhr.send();
}








document.addEventListener("DOMContentLoaded", function() {
    const toggle = document.querySelector('.toggle input');
    const hiddenField = document.getElementById('modeAncien');

    // Initialiser l'état du champ caché en fonction de l'état du toggle
    if (toggle.checked) {
        hiddenField.value = "ancien";
    } else {
        hiddenField.value = "";
    }

    // Mettre à jour le champ caché lorsque la bascule change
    toggle.addEventListener('change', function() {
        if (toggle.checked) {
            hiddenField.value = "ancien";  // La bascule est activée, on envoie "ancien"
        } else {
            hiddenField.value = "";  // La bascule est désactivée, on ne l'envoie pas
        }
    });
});


  const toggle = document.querySelector('input[type="checkbox"]');
  toggle.addEventListener('change', function() {
    if (this.checked) {
      console.log('Toggle activé');
    } else {
      console.log('Toggle désactivé');
    }
  });


    document.addEventListener("DOMContentLoaded", function () {
    const multiPaiementCheckbox = document.getElementById("multiPaiement");
    const paiementUniqueSection = document.getElementById("paiementUnique");
    const paiementMultipleSection = document.getElementById("paiementMultiple");

    // Fonction qui gère l'affichage du paiement multiple
    function togglePaiementMode() {
        if (multiPaiementCheckbox.checked) {
            paiementUniqueSection.style.display = "none";  // Masque le paiement unique
            paiementMultipleSection.style.display = "block";  // Affiche le paiement multiple
        } else {
            paiementUniqueSection.style.display = "block";  // Affiche le paiement unique
            paiementMultipleSection.style.display = "none";  // Masque le paiement multiple
        }
    }

    // Initialiser l'état du formulaire selon l'état de la case à cocher
    togglePaiementMode();

    // Ajouter un écouteur d'événements pour le changement de la case à cocher
    multiPaiementCheckbox.addEventListener("change", togglePaiementMode);
});




function annulerPaiement(idPaiement) {
    if (confirm("Êtes-vous sûr de vouloir annuler ce paiement?")) {
        $.ajax({
            url: 'modules/annuler_paiement.php',
            type: 'POST',
            data: { idPaiement: idPaiement },
            success: function (response) {
                alert(response);
                location.reload();
            },
            error: function (xhr, status, error) {
                alert("Une erreur s'est produite : " + error);
            }
        });
    }
}

$(document).ready(function () {
    const $apprenantSelect = $('#apprenant');
    if ($apprenantSelect.length) {
        const apprenantSelect = new Choices('#apprenant', {
            placeholderValue: 'SELECTONNER UN APPRENANT',
            noResultsText: 'Aucun résultat trouvé',
            shouldSort: true,
            searchEnabled: true,
            searchResultLimit: 10
        });
    }

    const $apprenantSelectList = $('#apprenanttFiltre');
    if ($apprenantSelectList.length) {
        const apprenantSelectList = new Choices('#apprenanttFiltre', {
            placeholderValue: 'SELECTONNER UN APPRENANT',
            noResultsText: 'Aucun résultat trouvé',
            shouldSort: false,
            searchEnabled: true,
            searchResultLimit: 10
        });
    }

    $('#apprenant').change(function () {
        let apprenantData = apprenantSelect.getValue();
        if (apprenantData.length > 0) {
            $('#typePaiement').trigger('change');
        }
    });

    function chargerPaiements(niveauId = '', typePaiementId = '', apprenantt = '', dateFiltre = '') {
        $.ajax({
            url: 'modules/get_paiements.php',
            type: 'POST',
            data: {
                niveau: niveauId,
                typePaiement: typePaiementId,
                apprenantt: apprenantt,
                dateFiltre: dateFiltre
            },
            success: function (data) {
                $('#listePaiements').html(data);
            }
        });
    }

    chargerPaiements();

    $('#niveauFiltre, #typePaiementFiltre, #apprenanttFiltre, #dateFiltre').change(function () {
        var niveauId = $('#niveauFiltre').val();
        var apprenantt = $('#apprenanttFiltre').val();
        var typePaiementId = $('#typePaiementFiltre').val();
        var dateFiltre = $('#dateFiltre').val();
        console.log("Filtrage : ", { niveauId, apprenantt, typePaiementId, dateFiltre });
        chargerPaiements(niveauId, typePaiementId, apprenantt, dateFiltre);
    });
});
</script>

