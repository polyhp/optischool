<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation OTP - OptiSchool</title>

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

                <div class="card external-card setup-width p-4 p-md-5">
                    <div class="text-center mb-4">
                        <a href="{{ route('landing') }}" class="text-decoration-none d-inline-block mb-3">
                            <i class="fa-solid fa-graduation-cap text-primary fs-1"></i>
                        </a>
                        <h2 class="fw-bold text-dark">Confirmez votre email</h2>
                        <p class="text-muted small mb-1">Inscription pour <strong>{{ $school_name }}</strong></p>
                        <p class="text-muted small">Code envoyé à <strong>{{ $email }}</strong></p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" role="alert">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('subscribe.verify.post') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Code OTP (6 chiffres)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-solid fa-shield-halved text-primary"></i></span>
                                <input type="text" name="otp" class="form-control premium-input border-start-0 rounded-end-4 text-center font-monospace fs-4 fw-bold" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required autofocus>
                            </div>
                            <small class="text-muted">Valide jusqu'à {{ $expires_at->format('H:i') }} ({{ config('opticlass.registration_otp_minutes', 15) }} min)</small>
                        </div>

                        <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-3 mb-3">
                            <i class="fa-solid fa-circle-check me-2"></i>Confirmer et créer mon espace
                        </button>
                    </form>

                    <form action="{{ route('subscribe.resend-otp') }}" method="POST" class="text-center">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <button type="submit" class="btn btn-link text-decoration-none small text-muted">
                            <i class="fa-solid fa-rotate-right me-1"></i>Renvoyer le code OTP
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('landing') }}#souscription" class="text-decoration-none text-muted small">
                            <i class="fa-solid fa-arrow-left me-1"></i> Modifier mes informations
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
