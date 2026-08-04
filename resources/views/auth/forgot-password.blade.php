<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - OptiSchool</title>
    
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
<body class="external-body">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6 d-flex justify-content-center">
                
                <div class="card external-card login-width p-4 p-md-5">
                    <div class="text-center mb-4">
                        <a href="{{ route('landing') }}" class="text-decoration-none d-inline-block mb-3">
                            <i class="fa-solid fa-graduation-cap text-primary fs-1"></i>
                        </a>
                        <h2 class="fw-bold text-dark">Identifiant ou mot de passe oublié ?</h2>
                        <p class="text-muted small">Saisissez votre e-mail pour afficher vos comptes et réinitialiser le mot de passe</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" role="alert" style="border-left: 5px solid #ef4444 !important;">
                            <div class="d-flex align-items-center gap-2 small">
                                <i class="fa-solid fa-circle-exclamation text-danger fs-5"></i>
                                <div>{{ $errors->first() }}</div>
                            </div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" role="alert" style="border-left: 5px solid #10b981 !important;">
                            <div class="d-flex align-items-center gap-2 small">
                                <i class="fa-solid fa-circle-check text-success fs-5"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('password.lookup') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Adresse Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-regular fa-envelope text-secondary"></i></span>
                                <input type="email" name="email" class="form-control premium-input border-start-0 rounded-end-4 ps-1" placeholder="Ex: email@ecole.com" value="{{ old('email') }}" required autofocus>
                            </div>
                        </div>

                        <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-3 mb-3">
                            <i class="fa-solid fa-magnifying-glass me-2"></i>Rechercher mes comptes
                        </button>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="text-decoration-none small text-muted">
                                <i class="fa-solid fa-arrow-left me-1"></i> Retourner à la connexion
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
