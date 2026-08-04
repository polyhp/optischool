@extends('layouts.app')

@section('title', 'Mon compte')
@section('page-title', 'Mon compte')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="fa-solid fa-user fs-4"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                        <p class="text-muted small mb-0">Gérez vos informations de connexion</p>
                    </div>
                </div>

                <div class="row g-3 mb-0">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Nom d'utilisateur</label>
                        <input type="text" class="form-control premium-input bg-light font-monospace" value="{{ $user->username ?: '—' }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Adresse e-mail</label>
                        <input type="email" class="form-control premium-input bg-light" value="{{ $user->email }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Rôle</label>
                        <input type="text" class="form-control premium-input bg-light" value="{{ \App\Http\Controllers\PasswordResetController::roleLabel($user->role) }}" readonly>
                    </div>
                    @if($user->ecole)
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Établissement</label>
                        <input type="text" class="form-control premium-input bg-light" value="{{ $user->ecole->name }}" readonly>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold text-primary mb-1"><i class="fa-solid fa-lock me-2"></i>Modifier le mot de passe</h5>
                <p class="text-muted small mb-4">Utilisez un mot de passe d'au moins 8 caractères.</p>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" style="border-left: 5px solid #ef4444 !important;">
                        <div class="d-flex align-items-center gap-2 small">
                            <i class="fa-solid fa-circle-exclamation text-danger"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('account.password.update') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Mot de passe actuel</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-solid fa-lock text-secondary"></i></span>
                            <input type="password" name="current_password" id="currentPassword" class="form-control premium-input border-start-0 ps-1" required autocomplete="current-password">
                            <button type="button" class="btn btn-outline-secondary bg-white border-start-0 rounded-end-4 px-3" onclick="togglePwd('currentPassword', 'eyeCurrent')">
                                <i class="fa-regular fa-eye text-secondary" id="eyeCurrent"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nouveau mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-solid fa-key text-secondary"></i></span>
                            <input type="password" name="password" id="newPassword" class="form-control premium-input border-start-0 ps-1" required minlength="8" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary bg-white border-start-0 rounded-end-4 px-3" onclick="togglePwd('newPassword', 'eyeNew')">
                                <i class="fa-regular fa-eye text-secondary" id="eyeNew"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Confirmer le nouveau mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fa-solid fa-key text-secondary"></i></span>
                            <input type="password" name="password_confirmation" id="confirmPassword" class="form-control premium-input border-start-0 ps-1" required minlength="8" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary bg-white border-start-0 rounded-end-4 px-3" onclick="togglePwd('confirmPassword', 'eyeConfirm')">
                                <i class="fa-regular fa-eye text-secondary" id="eyeConfirm"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn premium-btn premium-btn-primary px-4 py-2">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer le nouveau mot de passe
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
function togglePwd(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endsection
