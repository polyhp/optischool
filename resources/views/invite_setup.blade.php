<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurer votre Compte - OptiSchool</title>
    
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
            <div class="col-12 col-md-10 col-lg-8 d-flex justify-content-center">
                
                <div class="card external-card setup-width p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-graduation-cap text-primary fs-1 mb-2"></i>
                        <h2 class="fw-bold text-dark">Activer votre Compte</h2>
                        <p class="text-muted small">Votre identifiant est déjà attribué — définissez votre mot de passe pour activer votre accès</p>
                    </div>

                    @if (isset($errors) && (is_array($errors) ? count($errors) > 0 : ($errors instanceof \Illuminate\Support\ViewErrorBag ? $errors->any() : false)))
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" role="alert" style="border-left: 5px solid #ef4444 !important;">
                            <div class="d-flex align-items-center gap-2 small">
                                <i class="fa-solid fa-circle-exclamation text-danger fs-5"></i>
                                <div>{{ is_array($errors) ? reset($errors) : $errors->first() }}</div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('invite.setup', $token) }}" method="POST">
                        @csrf
                        
                        <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-user-lock me-2"></i>1. Identifiants de Connexion</h5>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-secondary">Nom & Prénom (Lecture seule)</label>
                                <input type="text" class="form-control premium-input bg-light" value="{{ $user->name }}" readonly>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-secondary">Adresse Email (Lecture seule)</label>
                                <input type="email" class="form-control premium-input bg-light" value="{{ $user->email }}" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">Nom d'utilisateur (généré automatiquement)</label>
                                <input type="text" class="form-control premium-input bg-light font-monospace fw-bold" value="{{ $user->username ?? 'Attribué à l\'activation' }}" readonly>
                                <small class="text-muted">Identifiant unique (nom + 3 chiffres). Conservez-le pour vous connecter.</small>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-secondary">Mot de passe</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="setupPassword" class="form-control premium-input" placeholder="Min. 8 caractères" required minlength="8" style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                    <button type="button" class="btn btn-outline-secondary bg-white border-start-0 border-secondary-subtle rounded-end-4 px-3" onclick="togglePasswordVisibility('setupPassword', 'eyeIconSetup')">
                                        <i class="fa-regular fa-eye text-secondary" id="eyeIconSetup"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-secondary">Confirmer le Mot de passe</label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" id="setupPasswordConfirm" class="form-control premium-input" placeholder="Confirmer" required minlength="8" style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                    <button type="button" class="btn btn-outline-secondary bg-white border-start-0 border-secondary-subtle rounded-end-4 px-3" onclick="togglePasswordVisibility('setupPasswordConfirm', 'eyeIconSetupConfirm')">
                                        <i class="fa-regular fa-eye text-secondary" id="eyeIconSetupConfirm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        @if($user->role !== 'super-admin')
                            <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-address-card me-2"></i>2. Informations Personnelles</h5>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Numéro de Téléphone</label>
                                    <input type="text" name="tel" class="form-control premium-input" placeholder="Ex: 0197000000" value="{{ old('tel', $employe ? $employe->tel : ($parent ? $parent->TelephoneParent : '')) }}" pattern="01[0-9]{8}" maxlength="10" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)" required>
                                    <small class="text-muted">10 chiffres, commençant par 01 (chiffres uniquement)</small>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Sexe</label>
                                    <select name="sexe" class="form-select premium-input" required>
                                        <option value="M" {{ (old('sexe', $employe ? $employe->sexe : ($parent ? $parent->SexeParent : '')) == 'M') ? 'selected' : '' }}>Masculin</option>
                                        <option value="F" {{ (old('sexe', $employe ? $employe->sexe : ($parent ? $parent->SexeParent : '')) == 'F') ? 'selected' : '' }}>Féminin</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary">Adresse de Résidence</label>
                                    <input type="text" name="adresse" class="form-control premium-input" placeholder="Ex: Cotonou, Bénin" value="{{ old('adresse', $employe ? $employe->adresse : ($parent ? $parent->AdresseParent : '')) }}" required>
                                </div>
                            </div>
                        @endif

                        <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-3">
                            <i class="fa-solid fa-circle-check me-2"></i>Enregistrer et Activer mon Compte
                        </button>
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
