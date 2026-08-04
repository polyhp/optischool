<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OptiSchool - Solution de Gestion Académique Premium</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 & FontAwesome (Localised) -->
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    
    <!-- Custom Premium Styles -->
    <link href="{{ asset('css/premium.css') }}" rel="stylesheet">
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light landing-navbar fixed-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('landing') }}">
                <i class="fa-solid fa-graduation-cap text-primary fs-3"></i>
                <span class="fw-extrabold text-dark tracking-wide">OPTISCHOOL</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="#souscription" class="btn premium-btn premium-btn-outline d-none d-sm-inline-block">Essai Gratuit</a>
                <a href="{{ route('login') }}" class="btn premium-btn premium-btn-primary"><i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Connexion</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section" style="margin-top: 80px;">
        <div class="hero-shape hero-shape-1"></div>
        <div class="hero-shape hero-shape-2"></div>
        
        <div class="container relative-content" style="position: relative; z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-12 col-lg-6">
                    <span class="pricing-badge-glass mb-3"><i class="fa-solid fa-sparkles text-primary me-2"></i>Nouvelle Version Rebrandée</span>
                    <h1 class="hero-title mt-2">Gérez votre <span>École</span> avec Prestige et Simplicité</h1>
                    <p class="hero-subtitle">OptiSchool is the ultimate multi-tenant school management portal. Track your learners, collect registrations and tuition fees, manage attendance, coordinate your staff, and control your budgets in one single premium platform.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#souscription" class="btn premium-btn premium-btn-primary btn-lg px-4 py-3">Créer mon Espace Gratuitement</a>
                        <a href="#features" class="btn premium-btn premium-btn-outline btn-lg px-4 py-3">Découvrir les Fonctionnalités</a>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="preview-container">
                        <div class="card glass-card border-0 p-3">
                            <img src="{{ asset('img/dashboard_preview.png') }}" alt="Dashboard Preview" class="img-fluid rounded-4 shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Alert status -->
    <div class="container mt-4">
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert" style="border-left: 5px solid #ef4444 !important;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-danger fs-5"></i>
                    <div>{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert" style="border-left: 5px solid #10b981 !important;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-check text-success fs-5"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- Features Section -->
    <section class="py-5" id="features">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="pricing-badge-glass">Pourquoi Choisir OptiSchool ?</span>
                <h2 class="fw-bold mt-3 text-dark fs-1">Un outil conçu pour le succès</h2>
            </div>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="card glass-card border-0 p-4 h-100">
                        <div class="feature-icon-glass"><i class="fa-solid fa-school"></i></div>
                        <h4 class="fw-bold text-dark mb-3">Espaces Dédiés</h4>
                        <p class="text-secondary">Chaque école dispose de son propre espace étanche. Vous pouvez même ajouter le logo personnalisé de votre établissement dans votre tableau de bord.</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card glass-card border-0 p-4 h-100">
                        <div class="feature-icon-glass"><i class="fa-solid fa-user-shield"></i></div>
                        <h4 class="fw-bold text-dark mb-3">Habilitations & Rôles</h4>
                        <p class="text-secondary">Attribuez des rôles précis à vos employés. Choisissez qui peut voir les notes, qui peut enregistrer des paiements ou des dépenses scolaires.</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card glass-card border-0 p-4 h-100">
                        <div class="feature-icon-glass"><i class="fa-solid fa-shield-halved"></i></div>
                        <h4 class="fw-bold text-dark mb-3">Sécurité & Traçabilité</h4>
                        <p class="text-secondary">Toutes les actions clés effectuées dans l'application sont enregistrées dans un journal de logs accessible en temps réel par les administrateurs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing and Subscription -->
    <section class="pricing-section" id="souscription">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-12 col-lg-5">
                    <span class="pricing-badge-glass">Offre de Lancement</span>
                    <h2 class="fw-bold mt-3 text-dark fs-1">Essayez gratuitement, payez quand vous grandissez</h2>
                    <p class="text-secondary mt-3">Créez votre espace sans payer. Profitez de 30 jours d'essai et jusqu'à 150 apprenants. Passez en Premium uniquement si vous en avez besoin.</p>
                    
                    <div class="card glass-card border-0 p-4 mt-4 bg-light shadow-sm">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold">Essai Gratuit</span>
                        </div>
                        <div class="pricing-price font-monospace" style="font-size: 2rem;">0 <span class="fs-4 text-success">FCFA</span></div>
                        <span class="text-secondary mt-1 d-block">Pendant {{ config('opticlass.trial_days') }} jours — max. {{ config('opticlass.trial_max_apprenants') }} apprenants</span>
                        <hr class="my-3">
                        <ul class="list-unstyled d-flex flex-column gap-2 mb-4">
                            <li><i class="fa-solid fa-check text-success me-2"></i> Création de compte immédiate</li>
                            <li><i class="fa-solid fa-check text-success me-2"></i> Toutes les fonctionnalités incluses</li>
                            <li><i class="fa-solid fa-check text-success me-2"></i> Jusqu'à {{ config('opticlass.trial_max_apprenants') }} apprenants</li>
                        </ul>
                        <div class="p-3 rounded-4 border bg-white">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="fa-solid fa-crown text-primary"></i>
                                <span class="fw-bold text-dark">Premium</span>
                                <span class="ms-auto fw-bold text-primary font-monospace">{{ number_format(config('opticlass.premium_price'), 0, ',', ' ') }} FCFA/an</span>
                            </div>
                            <small class="text-secondary">Apprenants illimités — accès sans limite de durée</small>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="card glass-card border-0 p-4 p-md-5">
                        <h3 class="fw-bold text-dark mb-4 text-center"><i class="fa-solid fa-circle-plus text-primary me-2"></i>Créer mon Espace Gratuitement</h3>
                        <form action="{{ route('subscribe.store') }}" method="POST">
                            @csrf
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary">Nom de l'École / Établissement</label>
                                    <input type="text" name="school_name" class="form-control premium-input" placeholder="Ex: Groupe Scolaire Le Savoir" value="{{ old('school_name') }}" required>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Nom de l'Administrateur</label>
                                    <input type="text" name="admin_name" class="form-control premium-input" placeholder="Ex: Jean DUPONT" value="{{ old('admin_name') }}" required>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Téléphone de Contact</label>
                                    <input type="tel" name="admin_phone" class="form-control premium-input" placeholder="Ex: 0197000000" value="{{ old('admin_phone') }}" pattern="01[0-9]{8}" maxlength="10" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)" required>
                                    <small class="text-muted">10 chiffres, commençant par 01 (chiffres uniquement)</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary">Adresse Email</label>
                                    <input type="email" name="admin_email" class="form-control premium-input" placeholder="Ex: direction@savoir.com" value="{{ old('admin_email') }}" required>
                                    <small class="text-muted">Un code OTP sera envoyé à cette adresse pour confirmer votre inscription.</small>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Mot de passe administrateur</label>
                                    <div class="input-group">
                                        <input type="password" name="admin_password" id="landingPassword" class="form-control premium-input" placeholder="Min. 8 caractères" required minlength="8" style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                        <button type="button" class="btn btn-outline-secondary bg-white border-start-0 border-secondary-subtle px-3" onclick="togglePasswordVisibility('landingPassword', 'eyeIconLanding')">
                                            <i class="fa-regular fa-eye text-secondary" id="eyeIconLanding"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Confirmer le mot de passe</label>
                                    <div class="input-group">
                                        <input type="password" name="admin_password_confirmation" id="landingPasswordConfirm" class="form-control premium-input" placeholder="Confirmer" required minlength="8" style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                        <button type="button" class="btn btn-outline-secondary bg-white border-start-0 border-secondary-subtle px-3" onclick="togglePasswordVisibility('landingPasswordConfirm', 'eyeIconLandingConfirm')">
                                            <i class="fa-regular fa-eye text-secondary" id="eyeIconLandingConfirm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 text-center">
                                <button type="submit" class="btn premium-btn premium-btn-primary btn-lg w-100 py-3"><i class="fa-solid fa-envelope-circle-check me-2"></i>Recevoir le code OTP et continuer</button>
                                <p class="small text-muted mt-3 mb-0"><i class="fa-solid fa-user-gear me-1"></i> Votre identifiant sera généré automatiquement à partir du nom de l'école.</p>
                                <p class="small text-muted mb-0"><i class="fa-solid fa-gift me-1"></i> {{ config('opticlass.trial_days') }} jours gratuits — {{ config('opticlass.trial_max_apprenants') }} apprenants max. Premium : {{ number_format(config('opticlass.premium_price'), 0, ',', ' ') }} FCFA/an.</p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-12 col-lg-4">
                    <a class="d-flex align-items-center gap-2 text-decoration-none mb-3" href="#">
                        <i class="fa-solid fa-graduation-cap text-primary fs-3"></i>
                        <span class="fw-bold text-white fs-4">OPTISCHOOL</span>
                    </a>
                    <p class="text-secondary small">La solution de gestion académique tout-en-un premium pour piloter vos établissements scolaires avec efficacité, transparence et prestige.</p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="text-secondary"><i class="fa-brands fa-facebook fs-5"></i></a>
                        <a href="#" class="text-secondary"><i class="fa-brands fa-twitter fs-5"></i></a>
                        <a href="#" class="text-secondary"><i class="fa-brands fa-linkedin fs-5"></i></a>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2 offset-lg-1">
                    <h6 class="text-white fw-bold mb-3">Navigation</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="{{ route('landing') }}" class="text-secondary text-decoration-none">Accueil</a></li>
                        <li><a href="#features" class="text-secondary text-decoration-none">Fonctionnalités</a></li>
                        <li><a href="#souscription" class="text-secondary text-decoration-none">Abonnement</a></li>
                        <li><a href="{{ route('login') }}" class="text-secondary text-decoration-none">Connexion</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Légal</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="#" class="text-secondary text-decoration-none">Mentions Légales</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">Confidentialité</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">Conditions d'Utilisation</a></li>
                    </ul>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Newsletter</h6>
                    <p class="text-secondary small">Inscrivez-vous pour recevoir nos dernières actualités et conseils sur la gestion scolaire.</p>
                    <form action="#" class="mt-3" onsubmit="event.preventDefault(); alert('Merci pour votre inscription à la newsletter !');">
                        <div class="input-group">
                            <input type="email" class="form-control premium-input bg-dark border-secondary text-white small" placeholder="Votre adresse email" style="border-top-right-radius: 0; border-bottom-right-radius: 0;" required>
                            <button class="btn btn-primary px-3" type="submit">S'abonner</button>
                        </div>
                    </form>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                 <p class="mb-0 small text-secondary">© 2026 OptiSchool. Conçu par GGLA pour le succès de vos écoles. Tous droits réservés.</p>
                <div class="d-flex gap-3 small">
                    <a href="#" class="text-secondary text-decoration-none">Support</a>
                    <a href="#" class="text-secondary text-decoration-none">FAQ</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);
            if (passwordInput && eyeIcon) {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            }
        }
    </script>
</body>
</html>
