<?php require "debug.php";
require "bd.php"; require "uppercase.php";
//---------------------------------------------- RECUPERER LES PARAMETRES COURANTES gestion de le session a utiliser
$settings=$db->query("SELECT Libelle as currentY, IdAnneeScolaire as id FROM settings LEFT JOIN anneescolaire ON settings.currentY = anneescolaire.IdAnneeScolaire"); 
//Même sans préfixe, MySQL trouve ces colonnes dans anneescolaire
while($setting = $settings->fetch()){
    $_SESSION['currentY'] = $setting['currentY'];
    $_SESSION['currentY_ID_SETTINGS'] = $setting['id'];
}

$idY= $_SESSION['currentY_ID_SETTINGS'];

// Récupérer les menus
$menus = $db->query("SELECT * FROM menus ORDER BY ordreMenu")->fetchAll(PDO::FETCH_ASSOC);


// Récupération des apprenants par défaut (par exemple, les 5 premiers)
$apprenantsDefault = $db->query("
SELECT i.IdInscription, i.Etat, a.NomApprenant, i.AnneeScolaire, a.PrenomApprenant, c.IdNiveau, c.LibelleClasse
            FROM apprenants a
            JOIN inscription i ON a.IdApprenant = i.IdApprenant
            JOIN classes c ON i.IdClasse = c.IdClasse
            WHERE AnneeScolaire= '$idY'
")->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title><?php if(isset($_SESSION['title'])) { echo $_SESSION['title']; } else { echo "Opti-Class"; } ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
 <script>
   WebFont.load({
     google: { families: ["Public Sans:300,400,500,600,700"] },
     custom: {
       families: [
         "Font Awesome 5 Solid",
         "Font Awesome 5 Regular",
         "Font Awesome 5 Brands",
         "simple-line-icons",
       ],
       urls: ["assets/css/fonts.min.css"],
     },
     active: function () {
       sessionStorage.fonts = true;
     },
   });
 </script>
 <!-- CSS Files -->
 <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
 <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
 <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
 <link rel="stylesheet" href="assets/css/plugins.min.css" />
 <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
 <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
 

 <!-- CSS Just for demo purpose, don't include it in your project -->
 <link rel="stylesheet" href="assets/css/demo.css" />
 <link rel="stylesheet" href="assets/css/styles.css" />
 <style>
 </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="#1E3A8A">
            <div class="sidebar-logo">
                <div class="logo-header" data-background-color="#1E3A8A">
                    <a href="index.php" class="logo">
                        <img src="assets/img/kaiadmin/opti-class.png" alt="navbar brand" class="navbar-brand" height="30" width="150" />
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
          <button class="topbar-toggler more">
           <i class="gg-more-vertical-alt"></i>
          </button>
                </div>
            </div>

            <div class="sidebar-wrapper scrollbar scrollbar-inner" style="background-color:#1E3A8A">
                <div class="sidebar-content">
                    <ul class="nav nav-secondary">
                        <li class="nav-item active">
                            <a>
                                <i class="fas fa-home"></i>
                                <p>TABLEAU DE BORD</p>
                            </a>
                        </li>
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">Gerer vos modules ici</h4>
                        </li>

<!-- SELECTION DYNAMIQUE DES MENUS ET DES SOUS MENUS -->
                        <?php foreach ($menus as $menu): ?>
                            <li class="nav-item">
                                <a data-bs-toggle="collapse" href="index.php#submenu<?= $menu['idmenu'] ?>" class="btn btn-default ">
                                    <span class="fs-3"><i class="fa fa-folder-open"></i> </span>
                                    <p><?= $menu['libellemenu'] ?></p>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse" id="submenu<?= $menu['idmenu'] ?>">
                                    <ul class="nav nav-collapse">
                                        <?php
                                        $submenus = $db->prepare("SELECT * FROM submenus WHERE idmenu = ? ORDER BY ordre");
                                        $submenus->execute([$menu['idmenu']]);
                                        while ($submenu = $submenus->fetch(PDO::FETCH_ASSOC)):
                                        ?>
                                            <li>
                                                <a href="<?= $submenu['refer'] ?>"><?= $submenu['submenu'] ?></a>
                                            </li>
                                        <?php endwhile; ?>
                                    </ul>
                                </div>
                            </li><br>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <!-- End Sidebar -->
        <div class="main-panel">
            

















<!-- NAV BAR -->

<div class="main-header">
       <div class="main-header-logo">
         <!-- Logo Header -->
         <div class="logo-header" data-background-color="dark">
           <a href="index.php" class="logo">
             <img
               src="assets/img/kaiadmin/logo_light.svg"
               alt="navbar brand"
               class="navbar-brand"
               height="20"
             />
           </a>
           <div class="nav-toggle">
             <button class="btn btn-toggle toggle-sidebar">
               <i class="gg-menu-right"></i>
             </button>
             <button class="btn btn-toggle sidenav-toggler">
               <i class="gg-menu-left"></i>
             </button>
           </div>
           <button class="topbar-toggler more">
             <i class="gg-more-vertical-alt"></i>
           </button>
         </div>
         <!-- End Logo Header -->
       </div>
       <!-- Navbar Header -->
       <nav
         class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
       >
         <div class="container-fluid">
           <nav
             class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex p-3"
           >
             <div class="input-group">
               <div class="input-group-prepend">
                 <button type="submit" class="btn btn-search pe-1">
                   <i class="fa fa-search search-icon"></i>
                 </button>
               </div>
               <input
                 type="text"
                 placeholder="Search ..."
                 class="form-control"
               />
             </div>
           </nav>

           <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">

<!-- Barre de recherche (Mobile Only) -->
<li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false" aria-haspopup="true">
        <i class="fa fa-search"></i>
    </a>
    <ul class="dropdown-menu dropdown-search animated fadeIn">
        <form class="navbar-left navbar-form nav-search">
            <div class="input-group">
                <input type="text" placeholder="Search ..." class="form-control" />
            </div>
        </form>
    </ul>
</li>

<!-- Bouton Inscription -->
<li class="nav-item btn-primary text-white pt-1 pb-1 p-3 mx-2 rounded" style="font-size:1rem;">
    <a href="creerApprenant.php" class="text-white"><i class="fa fa-user-plus" aria-hidden="true"></i> Inscription</a>
</li>

<!-- Bouton Paiement -->
<li class="nav-item btn-primary text-white pt-1 pb-1 p-3 mx-2 rounded" style="font-size:1rem;">
    <a href="paie.php" class="text-white"><i class="fa fa-dollar-sign" aria-hidden="true"></i> Paiement</a>
</li>

<!-- Notifications de messages -->
<li class="nav-item topbar-icon dropdown hidden-caret">
    <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-envelope"></i>
    </a>
    <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
        <li>
            <div class="dropdown-title d-flex justify-content-between align-items-center">
                Messages
                <a href="#" class="small">Mark all as read</a>
            </div>
        </li>
        <li>
            <div class="message-notif-scroll scrollbar-outer">
                <div class="notif-center">
                    <!-- Exemple de message -->
                    <a href="#">
                        <div class="notif-img">
                            <img src="assets/img/jm_denis.jpg" alt="Img Profile" />
                        </div>
                        <div class="notif-content">
                            <span class="subject">Jimmy Denis</span>
                            <span class="block">How are you?</span>
                            <span class="time">5 minutes ago</span>
                        </div>
                    </a>
                    <!-- Ajoutez d'autres messages ici -->
                </div>
            </div>
        </li>
        <li>
            <a class="see-all" href="javascript:void(0);">
                See all messages <i class="fa fa-angle-right"></i>
            </a>
        </li>
    </ul>
</li>

<!-- Notifications -->
<li class="nav-item topbar-icon dropdown hidden-caret">
    <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-bell"></i>
        <span class="notification">4</span>
    </a>
    <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
        <li>
            <div class="dropdown-title">
                You have 4 new notifications
            </div>
        </li>
        <li>
            <div class="notif-scroll scrollbar-outer">
                <div class="notif-center">
                    <!-- Exemple de notification -->
                    <a href="#">
                        <div class="notif-icon notif-primary">
                            <i class="fa fa-user-plus"></i>
                        </div>
                        <div class="notif-content">
                            <span class="block">New user registered</span>
                            <span class="time">5 minutes ago</span>
                        </div>
                    </a>
                    <!-- Ajoutez d'autres notifications ici -->
                </div>
            </div>
        </li>
        <li>
            <a class="see-all" href="javascript:void(0);">
                See all notifications <i class="fa fa-angle-right"></i>
            </a>
        </li>
    </ul>
</li>

<!-- Actions rapides (Dropdown de raccourcis) -->
<li class="nav-item topbar-icon dropdown hidden-caret">
    <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
        <i class="fas fa-layer-group"></i>
    </a>
    <div class="dropdown-menu quick-actions animated fadeIn">
        <div class="quick-actions-header">
            <span class="title mb-1">Quick Actions</span>
            <span class="subtitle op-7">Shortcuts</span>
        </div>
        <div class="quick-actions-scroll scrollbar-outer">
            <div class="quick-actions-items">
                <div class="row m-0">
                    <!-- Exemple d'action rapide -->
                    <a class="col-6 col-md-4 p-0" href="#">
                        <div class="quick-actions-item">
                            <div class="avatar-item bg-danger rounded-circle">
                                <i class="far fa-calendar-alt"></i>
                            </div>
                            <span class="text">Calendar</span>
                        </div>
                    </a>
                    <a class="col-6 col-md-4 p-0" href="#">
                        <div class="quick-actions-item">
                            <div class="avatar-item bg-warning rounded-circle">
                                <i class="fas fa-map"></i>
                            </div>
                            <span class="text">Maps</span>
                        </div>
                    </a>
                    <a class="col-6 col-md-4 p-0" href="#">
                        <div class="quick-actions-item">
                            <div class="avatar-item bg-info rounded-circle">
                                <i class="fas fa-file-excel"></i>
                            </div>
                            <span class="text">Reports</span>
                        </div>
                    </a>
                    <a class="col-6 col-md-4 p-0" href="#">
                        <div class="quick-actions-item">
                            <div class="avatar-item bg-success rounded-circle">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <span class="text">Emails</span>
                        </div>
                    </a>
                    <a class="col-6 col-md-4 p-0" href="#">
                        <div class="quick-actions-item">
                            <div class="avatar-item bg-primary rounded-circle">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <span class="text">Invoice</span>
                        </div>
                    </a>
                    <a class="col-6 col-md-4 p-0" href="#">
                        <div class="quick-actions-item">
                            <div class="avatar-item bg-secondary rounded-circle">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <span class="text">Payments</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</li>




<!-- Profil utilisateur -->
<li class="nav-item topbar-user dropdown hidden-caret">
    <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
        <div class="avatar-sm">
            <img src="assets/img/profile.png" alt="..." class="avatar-img rounded-circle" />
        </div>
        <span class="profile-username">
            <span class="op-7">Hi,</span>
            <span class="fw-bold">GGLA</span>
        </span>
    </a>
    <ul class="dropdown-menu dropdown-user animated fadeIn">
        <div class="dropdown-user-scroll scrollbar-outer">
            <li>
                <div class="user-box">
                    <div class="avatar-lg">
                        <img src="assets/img/profile.png" alt="image profile" class="avatar-img rounded" />
                    </div>
                    <div class="u-text">
                        <h4>GGLA</h4>
                        <p class="text-muted">info@gl-afrique.com</p>
                        <a href="profile.php" class="btn btn-xs btn-secondary btn-sm">View Profile</a>
                    </div>
                </div>
            </li>
            <li>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">My Profile</a>
                <a class="dropdown-item" href="#">My Balance</a>
                <a class="dropdown-item" href="#">Inbox</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">Account Setting</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">Logout</a>
            </li>
        </div>
    </ul>
</li>

</ul>

         </div>
       </nav>
       <!-- End Navbar -->
     </div>

  

