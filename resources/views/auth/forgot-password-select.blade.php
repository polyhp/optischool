<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir un compte - OptiSchool</title>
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
            <div class="col-12 col-md-10 col-lg-8 d-flex justify-content-center">

                <div class="card external-card login-width p-4 p-md-5 w-100">
                    <div class="text-center mb-4">
                        <a href="{{ route('landing') }}" class="text-decoration-none d-inline-block mb-3">
                            <i class="fa-solid fa-graduation-cap text-primary fs-1"></i>
                        </a>
                        <h2 class="fw-bold text-dark">Sélectionnez votre compte</h2>
                        <p class="text-muted small mb-0">Plusieurs comptes sont associés à <strong>{{ $email }}</strong></p>
                        <p class="text-muted small">Choisissez l'identifiant dont vous souhaitez réinitialiser le mot de passe</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" role="alert" style="border-left: 5px solid #ef4444 !important;">
                            <div class="d-flex align-items-center gap-2 small">
                                <i class="fa-solid fa-circle-exclamation text-danger fs-5"></i>
                                <div>{{ $errors->first() }}</div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="d-flex flex-column gap-3 mb-4">
                            @foreach($accounts as $account)
                                <label class="account-choice-card border rounded-4 p-3 d-flex align-items-start gap-3 cursor-pointer {{ old('user_id', $accounts->count() === 1 ? $accounts->first()->id : '') == $account->id ? 'border-primary bg-primary-subtle' : '' }}" style="cursor: pointer;">
                                    <input type="radio" name="user_id" value="{{ $account->id }}" class="form-check-input mt-1 flex-shrink-0"
                                           {{ old('user_id', $accounts->count() === 1 ? $accounts->first()->id : '') == $account->id ? 'checked' : '' }} required>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <span class="font-monospace fw-bold text-primary">{{ $account->username ?: 'Identifiant en attente' }}</span>
                                            <span class="badge bg-secondary-subtle text-secondary border">{{ \App\Http\Controllers\PasswordResetController::roleLabel($account->role) }}</span>
                                        </div>
                                        <div class="small text-dark fw-semibold">{{ $account->name }}</div>
                                        @if($account->ecole)
                                            <div class="small text-muted"><i class="fa-solid fa-school me-1"></i>{{ $account->ecole->name }}</div>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-3 mb-3">
                            <i class="fa-solid fa-paper-plane me-2"></i>Envoyer le code OTP pour ce compte
                        </button>

                        <div class="text-center">
                            <a href="{{ route('password.request') }}" class="text-decoration-none small text-muted">
                                <i class="fa-solid fa-arrow-left me-1"></i> Modifier l'adresse e-mail
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.account-choice-card').forEach(function(card) {
            card.addEventListener('click', function() {
                const radio = card.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
                document.querySelectorAll('.account-choice-card').forEach(function(c) {
                    c.classList.remove('border-primary', 'bg-primary-subtle');
                });
                card.classList.add('border-primary', 'bg-primary-subtle');
            });
        });
    </script>
</body>
</html>
