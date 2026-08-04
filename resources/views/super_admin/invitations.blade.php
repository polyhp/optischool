@extends('layouts.app')

@section('title', 'Invitations Administrateur - OptiSchool')
@section('page-title', 'Invitations')

@section('content')
<!-- Page Header Title block -->
<div class="d-flex align-items-center justify-content-between mb-4 pb-2">
    <div>
        <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-envelope-open-text text-primary me-2"></i>Invitations Administrateurs</h3>
        <p class="text-muted mb-0 small">Générez des liens d'accès uniques pour inviter d'autres super-administrateurs à gérer le système.</p>
    </div>
</div>

<div class="row g-4 mb-5">
    <!-- Send Invitation Form -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow rounded-4 p-4" style="background: white; border: 1px solid #e2e8f0 !important;">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-paper-plane text-primary me-2"></i>Inviter un administrateur</h5>
            <p class="text-muted small mb-4">Saisissez son nom et son email. Un lien d'activation unique et temporaire lui sera automatiquement envoyé.</p>

            <form action="{{ route('super-admin.invitations.send') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nom & Prénom</label>
                    <input type="text" name="name" class="form-control premium-input" placeholder="Ex: Jean Dupont" required value="{{ old('name') }}">
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Adresse Email</label>
                    <input type="email" name="email" class="form-control premium-input" placeholder="Ex: jean.dupont@gmail.com" required value="{{ old('email') }}">
                </div>
                <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-3 fw-bold">
                    <i class="fa-solid fa-paper-plane me-2"></i>Envoyer l'invitation
                </button>
            </form>
        </div>
    </div>

    <!-- Pending Invitations List -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow rounded-4 p-4 h-100" style="background: white; border: 1px solid #e2e8f0 !important;">
            <h5 class="fw-bold text-dark mb-4 pb-3 border-bottom"><i class="fa-solid fa-hourglass-half text-secondary me-2"></i>Invitations en attente d'activation</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="table-light">
                            <th class="fw-bold py-3" style="width: 30%;">Destinataire</th>
                            <th class="fw-bold py-3" style="width: 40%;">Adresse Email</th>
                            <th class="fw-bold py-3" style="width: 18%;">Envoyée le</th>
                            <th class="fw-bold py-3 text-end" style="width: 12%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invitations as $invitation)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 15px;">{{ $invitation->name }}</div>
                                    <span class="badge bg-warning-subtle text-warning px-2 py-0.5 rounded-pill font-monospace" style="font-size: 9px; font-weight: 800;">EN ATTENTE</span>
                                </td>
                                <td>
                                    <div class="text-secondary"><i class="fa-regular fa-envelope me-2"></i>{{ $invitation->email }}</div>
                                </td>
                                <td class="small text-muted font-monospace">
                                    {{ \Carbon\Carbon::parse($invitation->created_at)->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('super-admin.invitations.cancel', $invitation->id) }}" method="POST" class="m-0" onsubmit="return confirm('Annuler cette invitation ? Le lien d\'activation ne fonctionnera plus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">
                                            <i class="fa-solid fa-ban me-1"></i> Annuler
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <div class="rounded-circle p-4 bg-light d-inline-block mb-3">
                                        <i class="fa-solid fa-envelope-open fs-2 text-secondary"></i>
                                    </div>
                                    <p class="mb-0 fw-medium">Aucune invitation en attente pour le moment.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
