<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Prêt - OptiSchool</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link href="{{ asset('css/premium.css') }}" rel="stylesheet">
</head>

<body class="external-body">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6 d-flex justify-content-center">

                <div class="card external-card setup-width">
                    <div class="success-header">
                        <i class="fa-solid fa-circle-check fs-1 mb-3 text-white"></i>
                        <h2 class="fw-bold mb-0">
                            @if(!empty($is_premium))
                                Premium Activé !
                            @else
                                Espace École Créé !
                            @endif
                        </h2>
                        <p class="mb-0 mt-1 opacity-75">Bienvenue sur OptiSchool, {{ $school_name }}</p>
                    </div>

                    <div class="p-4 p-md-5">
                        @if(!empty($is_trial))
                            <div class="alert alert-success border-0 rounded-4 mb-4">
                                <i class="fa-solid fa-gift me-2"></i>
                                Votre essai gratuit est actif : <strong>{{ $trial_days }} jours</strong> et jusqu'à <strong>{{ $trial_max_apprenants }} apprenants</strong>.
                                @if(!empty($trial_ends_at))
                                    <br><small>Expire le {{ $trial_ends_at->format('d/m/Y') }}</small>
                                @endif
                            </div>
                            <p class="text-center text-secondary">Votre espace est prêt. Un email de confirmation a été envoyé à <strong>{{ $email }}</strong>.</p>
                        @elseif(!empty($is_premium))
                            <p class="text-center text-secondary">Votre paiement a été validé. Votre établissement bénéficie maintenant d'un accès Premium illimité.</p>
                        @else
                            <p class="text-center text-secondary">Votre espace dédié est prêt à être utilisé. Un email contenant vos identifiants vient de vous être envoyé à <strong>{{ $email }}</strong>.</p>
                        @endif

                        <div class="text-center my-4">
                            <span class="text-secondary small d-block mb-2 font-weight-bold">IDENTIFIANTS D'ADMINISTRATEUR :</span>
                            <div class="credential-box text-start">
                                <span class="copy-badge"><i class="fa-solid fa-shield-halved me-1"></i>Sécurisé</span>
                                <div class="mb-2">
                                    <span class="text-muted small">Identifiant généré automatiquement :</span>
                                    <div class="fw-bold text-dark fs-5 font-monospace">{{ $username }}</div>
                                </div>
                            </div>
                            <span class="text-muted small mt-2 d-block"><i class="fa-solid fa-key me-1"></i> Connectez-vous avec cet identifiant et le mot de passe choisi lors de l'inscription.</span>
                            <span class="text-muted small d-block">Format : nom de l'établissement + code numérique (ex. <span class="font-monospace">cspolyhp4821</span>).</span>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('login') }}" class="btn premium-btn premium-btn-primary w-100 py-3">
                                <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Se connecter et configurer mon établissement
                            </a>
                            <p class="text-muted small text-center mt-3 mb-0">Un assistant pas à pas vous guidera pour paramétrer votre école avant d'accéder au tableau de bord.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
