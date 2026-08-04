<?php
// Récupération des niveaux
$niveaux = $db->query("SELECT * FROM niveaux");
$idY=$_SESSION['currentY_ID_SETTINGS'];
// Récupération des sous-classes
$sousClasses = $db->query("SELECT * FROM classes");

// Récupération des apprenants par défaut (par exemple, les 5 premiers)
$apprenantsDefault = $db->query("
SELECT i.IdInscription, i.Etat, a.NomApprenant, i.AnneeScolaire, a.PrenomApprenant, c.IdNiveau, c.LibelleClasse
            FROM apprenants a
            JOIN inscription i ON a.IdApprenant = i.IdApprenant
            JOIN classes c ON i.IdClasse = c.IdClasse
            WHERE AnneeScolaire= '$idY'
")->fetchAll(PDO::FETCH_ASSOC);

// Logique de liaison
if (isset($_POST['lier'])) {
    if (!empty($_POST['appr']) && !empty($_POST['parent'])) {
        $appr = $_POST['appr'];
        $parent = $_POST['parent'];
        // Vérifier l'existence
        $verify = $db->prepare("SELECT COUNT(*) FROM famille WHERE IdApprenant = ? AND IdParent=? ");
        $verify->execute([$appr, $parent]);
        $verif = $verify->fetchColumn();

        if ($verif > 0) {
            $successMsgLier2 = "<span class=''>Parent déjà lié</span>";
            $successMsgLier = "btn-danger";
        } else {
            try {
                $lier = $db->prepare("INSERT INTO famille (IdApprenant, IdParent) VALUES (?, ?)");
                $lier->execute([$appr, $parent]);

                if ($lier) {
                    $successMsgLier = "bg-primary";
                    $successMsgLier2 = "Parent lié(e)";
                    echo "<meta http-equiv='refresh' content='0;url=creerApprenant.php'>";
                }
            } catch (PDOException $e) {
                $successMsgLier = "bg-danger";
                $successMsgLier2 = "Déjà lié(e) à l'apprenant"; // Optionnel : pour le débogage
            }
        }
    } else {
        $successMsgLier = "bg-danger";
        $successMsgLier2 = "Veuillez remplir tous les champs.";
    }
}

// Logique pour récupérer les apprenants
$whereClauses = [];
$params = [];

if (isset($_GET['niveau']) && !empty($_GET['niveau'])) {
    $whereClauses[] = "inscription.IdClasse IN (SELECT IdClasse FROM classes WHERE IdNiveau = ?) AND inscription.AnneeScolaire= '$idY'";
    $params[] = $_GET['niveau'];
}

if (isset($_GET['sousClasse']) && !empty($_GET['sousClasse'])) {
    $whereClauses[] = "inscription.IdClasse = ? AND inscription.AnneeScolaire= '$idY'";
    $params[] = $_GET['sousClasse'];
}

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = '%' . $_GET['search'] . '%';
    $whereClauses[] = "(NomApprenant LIKE ? OR PrenomApprenant LIKE ?) AND inscription.AnneeScolaire= '$idY'";
    $params[] = $search;
    $params[] = $search;
}

if (isset($_GET['apprenantt']) && !empty($_GET['apprenantt'])) {
    $whereClauses[] = "inscription.IdInscription = ? AND inscription.AnneeScolaire= '$idY'";
    $params[] = $_GET['apprenantt'];
}

if (isset($idY)) {
    $whereClauses[] = "inscription.AnneeScolaire = ? AND inscription.AnneeScolaire= '$idY'";
    $params[] = $idY;
}

$whereSql = '';
if (!empty($whereClauses)) {
    $whereSql = 'WHERE ' . implode(' AND ', $whereClauses);
}
$whereSql = '';
if (!empty($whereClauses)) {
    $whereSql = 'WHERE ' . implode(' AND ', $whereClauses);
}

$apprs = $db->prepare("
SELECT 
    apprenants.IdApprenant AS Idappr,
    NomApprenant,
    PrenomApprenant,
    TelephoneParent,
    SexeApprenant,
    DateNaisApprenant,
    AnneeScolaire,
    inscription.IdClasse as idclasse,
    GROUP_CONCAT(NomParent SEPARATOR ', ') AS NomParents,
    GROUP_CONCAT(PrenomParent SEPARATOR ', ') AS PrenomParents,
    GROUP_CONCAT(TelephoneParent SEPARATOR ', ') AS TelephoneParents,
    LibelleClasse,
    inscription.Etat
FROM 
    inscription
JOIN 
    apprenants ON inscription.IdApprenant = apprenants.IdApprenant
LEFT JOIN 
    classes ON inscription.IdClasse = classes.IdClasse
LEFT JOIN 
    famille ON famille.IdApprenant = apprenants.IdApprenant
LEFT JOIN 
    parents ON famille.IdParent = parents.IdParent
{$whereSql}
GROUP BY 
    apprenants.IdApprenant, 
    NomApprenant, 
    PrenomApprenant, 
    TelephoneParent,
    SexeApprenant, 
    DateNaisApprenant, 
    AnneeScolaire,
    inscription.IdClasse,
    LibelleClasse,
    inscription.Etat
ORDER BY 
    NomApprenant ASC
");
$apprs->execute($params);
?>









<div class="container-fluid ">
    <div class="card-body">
        <!-- Card Header -->
        <div class="d-flex justify-content-between align-items-center bg-primary text-white p-3 rounded-top">
            <span class="card-title text-white" style="font-size:15px">LISTE DES APPRENANTS</span>
            <button class="btnModal btn btn-light rounded signAbd" name="aband" data-bs-toggle="modal" data-bs-target="#aband">
                <i class="fas fa-exclamation-circle text-primary"></i> Signaler Abandon
            </button>
        </div>
        
        <!-- Formulaire de recherche -->
        <form method="GET" action="#table-apprenants" class="alert alert-light d-flex flex-wrap justify-content-between mb-2 p-3">
            <!-- Niveau -->
            <div class="form-group me-2 mb-2 mb-sm-0">
                <select name="niveau" class="form-control" onchange="this.form.submit()" style="border:1px solid green;">
                    <option value="">-- Choisir un niveau --</option>
                    <?php while ($niveau = $niveaux->fetch()) { ?>
                        <option value="<?= $niveau['IdNiveau'] ?>" <?= (isset($_GET['niveau']) && $_GET['niveau'] == $niveau['IdNiveau']) ? 'selected' : '' ?>>
                            <?= $niveau['Code'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Sous-classe -->
            <div class="form-group me-2 mb-2 mb-sm-0">
                <select name="sousClasse" class="form-control" onchange="this.form.submit()" style="border:1px solid green;">
                    <option value="">-- Choisir une sous-classe --</option>
                    <?php while ($sousClasse = $sousClasses->fetch()) { ?>
                        <option value="<?= $sousClasse['IdClasse'] ?>" <?= (isset($_GET['sousClasse']) && $_GET['sousClasse'] == $sousClasse['IdClasse']) ? 'selected' : '' ?>>
                            <?= $sousClasse['LibelleClasse'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Apprenant -->
            <div class="form-group me-2 mb-2 mb-sm-0">
                <select id="apprenantt" name="apprenantt" class="form-control" onchange="this.form.submit()" required>
                    <option value="">Sélectionner / Rechercher un apprenant</option>
                    <?php foreach ($apprenantsDefault as $appr) { ?>
                        <option value="<?= $appr['IdInscription'] ?>" <?= (isset($_GET['apprenantt']) && $_GET['apprenantt'] == $appr['IdInscription']) ? 'selected' : '' ?>>
                            <?= $appr['NomApprenant'] . ' ' . $appr['PrenomApprenant'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Bouton Réinitialiser -->
            <div class="form-group">
                <a href="creerApprenant.php#table-apprenants" class="btn btn-secondary">Réinitialiser</a>
            </div>
        </form>
</div>














<div class="table-responsive">
    <table class="table table-sm table-striped">
        <thead class="thead-light">
            <tr>
                <th scope="col" style="background-color:#FFFFEF; font-weight:bold; color:blue">Nom</th>
                <th scope="col" style="background-color:#FFFFEF; font-weight:bold; color:blue">Prénom</th>
                <th scope="col" style="background-color:#FFFFEF; font-weight:bold; color:blue">Classe</th>
                <th scope="col" style="background-color:#FFFFEF; font-weight:bold; color:blue">Tel Parent</th>
                <th class="text-center <?= isset($successMsgLier) ? $successMsgLier : "bg-success" ?> text-light">
                    <?= isset($successMsgLier2) ? $successMsgLier2 : "ACTIONS" ?>
                </th>
            </tr>
        </thead>
        <?php while ($appr = $apprs->fetch()) { ?>
            <tbody>
                <tr>
                    <th class="<?php if($appr['Etat']=="abandon"){ ?>table-danger text-dark<?php } elseif($appr['Etat']=="transfert"){ ?>table-secondary text-dark<?php }else{echo "table-striped";} ?>" scope="row"><?= $appr['NomApprenant'] ?></th>
                    <th class="<?php if($appr['Etat']=="abandon"){ ?>table-danger text-dark<?php } elseif($appr['Etat']=="transfert"){ ?>table-secondary text-dark<?php }else{echo "table-striped";} ?>"><?= $appr['PrenomApprenant'] ?></th>
                    <th class="<?php if($appr['Etat']=="abandon"){ ?>table-danger text-dark<?php } elseif($appr['Etat']=="transfert"){ ?>table-secondary text-dark<?php }else{echo "table-striped";} ?>"><?= $appr['LibelleClasse'] ?></th>
                    <th class="<?php if($appr['Etat']=="abandon"){ ?>table-danger text-dark<?php } elseif($appr['Etat']=="transfert"){ ?>table-secondary text-dark<?php }else{echo "table-striped";} ?>"><?= $appr['TelephoneParent'] ?></th>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <!-- View Button -->
                            <button style="border:none; font-size:1.2rem" name="see" data-id="<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'see'.$appr['Idappr'] ?>" class="btnModal">
                                <i class="fas fa-eye text-primary" data-bs-toggle="modal" data-bs-target="#<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'see'.$appr['Idappr'] ?>"></i>
                            </button>
                            <!-- Edit Button -->
                            <button style="border:none; font-size:1.2rem" name="edit" data-id="<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'edit'.$appr['Idappr'] ?>" class="btnModal">
                                <i class="fas fa-edit text-success" data-bs-toggle="modal" data-bs-target="#<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'edit'.$appr['Idappr'] ?>"></i>
                            </button>
                            <!-- Delete Button -->
                            <button style="border:none; font-size:1.2rem" name="delete" data-id="<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'suppr'.$appr['Idappr'] ?>" class="btnModal">
                                <i class="fas fa-exclamation-circle text-danger" data-bs-toggle="modal" data-bs-target="#<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'suppr'.$appr['Idappr'] ?>"></i>
                            </button>
                            <!-- Parent Linking Form -->
                            <form action="" method="POST" class="d-flex gap-1">
                                <input type="hidden" name="appr" value="<?= $appr['Idappr'] ?>">
                                <select name="parent" id="parent" class="form-select form-select-sm" required>
                                    <option value="">Liste des parents</option>
                                    <?php $parents = $db->query("SELECT * FROM parents"); foreach ($parents as $parent) { ?>
                                        <option value="<?= $parent['IdParent'] ?>"><?= $parent['NomParent'].' '.$parent['PrenomParent'].' - '.$parent['TelephoneParent'] ?></option>
                                    <?php } ?>
                                </select>
                                <button type="submit" name="lier" class="btn btn-sm btn-primary">Lier</button>
                            </form>
                            <!-- Add New Parent Button -->
                            <button style="border:none; font-size:1.2rem" name="newparent" data-id="<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'newparent'.$appr['Idappr'] ?>" class="btnModal">
                                <i class="fa fa-plus text-primary" data-bs-toggle="modal" data-bs-target="#<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'newparent'.$appr['Idappr'] ?>"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
















                    <!-- Modal pour voir les détails -->
                    <div class="modal fade" id="<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'see'.$appr['Idappr'] ?>" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header bg-primary">
                                    <h5 class="modal-title" id="exampleModalCenteredScrollableTitle">INFORMATION DE L'APPRENANT</h5>
                                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" id="bodymodal">
                                    <ul class="justify-content-center">
                                        <li><strong>NOM : </strong><?= $appr['NomApprenant'] ?></li><hr>
                                        <li><strong>PRENOM : </strong><?= $appr['PrenomApprenant'] ?></li><hr>
                                        <li><strong>SEXE : </strong><?= $appr['SexeApprenant'] ?></li><hr>
                                        <li><strong>Date de Naissance : </strong><?= $appr['DateNaisApprenant'] ?></li><hr>
                                    </ul>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h5>PARENT(S)</h5>
                                            <?php 
                                            $id_ = $appr['Idappr'];
                                            $parents = $db->query("SELECT famille.id as ID, parents.IdParent, NomParent, PrenomParent FROM parents, famille, apprenants WHERE parents.IdParent = famille.IdParent AND apprenants.IdApprenant = famille.IdApprenant AND apprenants.IdApprenant = '$id_'");  
                                            foreach ($parents as $parent) { 
                                                $id = $parent['ID']; ?>
                                                <form action="" method="POST" id="editClasseForm-<?= $id ?>">
                                                    <?= $parent['NomParent'].' '.$parent['PrenomParent'] ?> ►
                                                    <button type="button" onclick="deleteLier(<?= $id ?>)" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                                </form><hr>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Fermer</button>
                                </div>
                            </div>
                        </div>
                    </div>












                    <!-- Modal pour éditer l'apprenant -->
                    <div class="modal fade" id="<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'edit'.$appr['Idappr'] ?>" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header bg-success">
                                    <h5 class="modal-title" id="exampleModalCenteredScrollableTitle">Editer l'apprenant</h5>
                                    <button type="button" class="btn-close bg-danger active" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" id="bodymodal">
                                    <?php include('modules/editmodal/appr.php'); ?>
                                </div>
                            </div>
                        </div>
                    </div>


















                    <!-- Modal pour faire abndon ou transfert ou annuler l'apprenant -->
                    <div class="modal fade" id="<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'suppr'.$appr['Idappr'] ?>" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header bg-danger">
                                    <h5 class="modal-title text-center" id="exampleModalCenteredScrollableTitle">CHOISIR UNE ACTION</h5>
                                    <button type="button" class="btn-close bg-danger active" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" id="bodymodal">
                                    <form action="#table-apprenants" method="post">
                                        <center>
                                            <legend>Choisir une action</legend>
                                            <div class="d-flex justify-content-center gap-5">
                                                <?php if($appr['Etat']!="abandon"){ ?>
                                                <button type="submit" name="deleteappr" class="btn btn-danger" value="<?= $appr["Idappr"] ?>"> Abandon</button>
                                                <?php } ?>

                                                <?php if($appr['Etat']!="transfert"){ ?>                                                
                                                <button type="submit" name="deleteappr1" class="btn btn-primary" value="<?= $appr["Idappr"] ?>">Transfert</button>                                                
                                                <?php } ?>   

                                                <?php if($appr['Etat']!="actif"){ ?>                                                
                                                <button type="submit" name="deleteappr0" class="btn btn-success" value="<?= $appr["Idappr"] ?>">Actif ✔</button>  
                                                <?php } ?>                                                                                              
                                            </div>
                                        </center>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>









                    <!-- Modal pour créer un nouveau parent -->
                    <div class="modal fade" id="<?= $appr['SexeApprenant'].$appr['DateNaisApprenant'].'newparent'.$appr['Idappr'] ?>" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-light">
                                    <h5 class="modal-title" id="exampleModalCenteredScrollableTitle">Créer un parent</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" id="bodymodal">
                                    <?php include('formParents.php'); ?>
                                </div>
                            </div>
                        </div>
                    </div>











                         <!-- Modal pour signaler un abandon -->
                   <div class="modal fade" id="aband" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="height: 500px;">
                            <div class="modal-content" style="height: 40vh;">
                                <div class="modal-header bg-success">
                                    <h5 class="modal-title" id="exampleModalCenteredScrollableTitle">SIGNALER ABANDON</h5>
                                    <button type="button" class="btn-close bg-danger active" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" id="bodymodal">
                                    <?php include('modules/editmodal/aband.php'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
















                <?php } ?>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<script>


$(document).ready(function () {

/*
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

    $(document).ready(function () {
    const apprenantSelectAbd = new Choices('#apprenants', {
        placeholderValue: 'Sélectionner un apprenant',
        noResultsText: 'Aucun résultat trouvé',
        shouldSort: false,
        searchEnabled: true,
        searchResultLimit: 10
    });
}); */

    const $apprenantSelect = $('#apprenantt');
    if ($apprenantSelect.length) {
        const apprenantSelectList = new Choices($apprenantSelect[0], {
            placeholderValue: '', 
            noResultsText: 'Aucun résultat trouvé',
            shouldSort: false,
            searchEnabled: true,
            searchResultLimit: 10
        });

        $('#apprenantt').change(function () {
            let apprenantData = apprenantSelect.getValue(); // Récupérer les informations de l'apprenant sélectionné
            alert(apprenantData);
        });
    } else {
        console.error('Apprenant non trouvé');
    }

    // Fonction pour supprimer un lien entre parents et apprenants
    window.deleteLier = function(id) {
        if (confirm('Êtes-vous sûr de vouloir délier ?')) {
            window.location.href = 'modules/liaison.php?action=delete&id=' + id;
        }
    }
});



function deleteLier(id) {
    if (confirm('Êtes-vous sûr de vouloir délier ?')) {
        window.location.href = 'modules/liaison.php?action=delete&id=' + id;
    }
}
</script>
