<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - OptiSchool</title>
    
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
                        <h2 class="fw-bold text-dark">Connexion</h2>
                        <p class="text-muted small">Accédez à votre espace école OptiSchool</p>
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

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Identifiant ou Adresse Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-regular fa-user text-secondary"></i></span>
                                <input type="text" name="identity" class="form-control premium-input border-start-0 rounded-end-4 ps-1" placeholder="Ex: admin_xyz ou email@ecole.com" value="{{ old('identity') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-solid fa-lock text-secondary"></i></span>
                                <input type="password" name="password" id="loginPassword" class="form-control premium-input border-start-0 ps-1" placeholder="Votre mot de passe" required style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                <button type="button" class="btn btn-outline-secondary bg-white border-start-0 border-secondary-subtle rounded-end-4 px-3" onclick="togglePasswordVisibility('loginPassword', 'eyeIconLogin')">
                                    <i class="fa-regular fa-eye text-secondary" id="eyeIconLogin"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
                                <label class="form-check-label small text-secondary" for="rememberMe">Se souvenir de moi</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none fw-semibold">Mot de passe oublié ?</a>
                        </div>

                        <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-3">
                            <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Se Connecter
                        </button>

                        <div class="text-center mt-4">
                            <a href="{{ route('landing') }}" class="text-decoration-none small text-muted">
                                <i class="fa-solid fa-arrow-left me-1"></i> Retourner à l'accueil
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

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
