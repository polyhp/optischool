<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe - OptiSchool</title>
    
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
                        <h2 class="fw-bold text-dark">Nouveau mot de passe</h2>
                        <p class="text-muted small">Saisissez le code OTP reçu par e-mail et définissez votre nouveau mot de passe</p>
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

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ old('email', $email) }}">
                        <input type="hidden" name="user_id" value="{{ old('user_id', $user?->id) }}">

                        @if($user)
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Compte sélectionné</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-regular fa-user text-secondary"></i></span>
                                <input type="text" class="form-control premium-input border-start-0 rounded-end-4 ps-1 bg-light font-monospace fw-bold" value="{{ $user->username ?: $user->name }}" readonly>
                            </div>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>
                        @else
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Adresse Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-regular fa-envelope text-secondary"></i></span>
                                <input type="email" name="email" class="form-control premium-input border-start-0 rounded-end-4 ps-1 bg-light" value="{{ old('email', $email) }}" readonly required>
                            </div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Code OTP (6 chiffres)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-solid fa-key text-secondary"></i></span>
                                <input type="text" name="otp" class="form-control premium-input border-start-0 rounded-end-4 ps-1 text-center font-monospace fs-5 fw-bold" placeholder="123456" maxlength="6" value="{{ old('otp') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nouveau mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-solid fa-lock text-secondary"></i></span>
                                <input type="password" name="password" id="resetPasswordInput" class="form-control premium-input border-start-0 ps-1" placeholder="Min. 8 caractères" required style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                <button type="button" class="btn btn-outline-secondary bg-white border-start-0 border-secondary-subtle rounded-end-4 px-3" onclick="togglePasswordVisibility('resetPasswordInput', 'eyeIconReset')">
                                    <i class="fa-regular fa-eye text-secondary" id="eyeIconReset"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Confirmer le mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-solid fa-lock text-secondary"></i></span>
                                <input type="password" name="password_confirmation" id="resetPasswordConfirm" class="form-control premium-input border-start-0 ps-1" placeholder="Confirmer le mot de passe" required style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                <button type="button" class="btn btn-outline-secondary bg-white border-start-0 border-secondary-subtle rounded-end-4 px-3" onclick="togglePasswordVisibility('resetPasswordConfirm', 'eyeIconResetConfirm')">
                                    <i class="fa-regular fa-eye text-secondary" id="eyeIconResetConfirm"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-3 mb-3">
                            <i class="fa-solid fa-check me-2"></i>Réinitialiser le mot de passe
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
