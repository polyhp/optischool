@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs - OptiSchool')
@section('page-title', 'Utilisateurs')

@section('content')
<!-- Page Header Title block -->
<div class="d-flex align-items-center justify-content-between mb-4 pb-2">
    <div>
        <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-users text-primary me-2"></i>Gestion globale des Utilisateurs</h3>
        <p class="text-muted mb-0 small">Surveillez les comptes, gérez les rôles ou désactivez/suspendz temporairement des accès.</p>
    </div>
</div>

<div class="card border-0 shadow rounded-4 p-4 mb-5" style="background: white; border: 1px solid #e2e8f0 !important;">
    <!-- Filters & Search Form -->
    <form action="{{ route('super-admin.users') }}" method="GET" class="row g-3 align-items-center mb-4 pb-3 border-bottom">
        <div class="col-12 col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary" style="border: 2px solid #1572e8 !important; border-top-left-radius: 12px; border-bottom-left-radius: 12px;"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="search" class="form-control premium-input border-start-0" placeholder="Rechercher par nom, email, identifiant..." value="{{ $search }}" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
            </div>
        </div>
        <div class="col-12 col-md-3">
            <select name="role" class="form-select premium-input" onchange="this.form.submit()">
                <option value="">Tous les rôles</option>
                <option value="super-admin" {{ $role === 'super-admin' ? 'selected' : '' }}>Super-Administrateurs</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administrateurs École</option>
                <option value="employe" {{ $role === 'employe' ? 'selected' : '' }}>Employés / Enseignants</option>
                <option value="parent" {{ $role === 'parent' ? 'selected' : '' }}>Parents</option>
            </select>
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn premium-btn premium-btn-primary px-4 flex-grow-1"><i class="fa-solid fa-filter me-2"></i>Filtrer</button>
            @if($search || $role)
                <a href="{{ route('super-admin.users') }}" class="btn btn-outline-secondary rounded-pill px-3 d-flex align-items-center justify-content-center" title="Réinitialiser"><i class="fa-solid fa-arrow-rotate-left"></i></a>
            @endif
        </div>
    </form>

    <!-- Table of Users -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="table-light">
                    <th class="fw-bold py-3" style="width: 25%;">Utilisateur</th>
                    <th class="fw-bold py-3" style="width: 25%;">Identifiants uniques</th>
                    <th class="fw-bold py-3" style="width: 15%;">Rôle</th>
                    <th class="fw-bold py-3" style="width: 15%;">Établissement rattaché</th>
                    <th class="fw-bold py-3 text-center" style="width: 10%;">Statut</th>
                    <th class="fw-bold py-3 text-end" style="width: 10%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background={{ $user->role === 'super-admin' ? '1e3a8a' : '64748b' }}&color=fff&rounded=true" alt="Avatar" width="40" height="40" class="rounded-circle border">
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 15px;">{{ $user->name }}</div>
                                    <small class="text-muted">Inscrit le : {{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small fw-semibold text-primary font-monospace mb-1"><i class="fa-regular fa-user me-2"></i>{{ $user->username ?? 'Non activé' }}</div>
                            <div class="small text-secondary"><i class="fa-regular fa-envelope me-2"></i>{{ $user->email }}</div>
                        </td>
                        <td>
                            @switch($user->role)
                                @case('super-admin')
                                    <span class="badge bg-primary px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-user-shield me-1"></i> Super-Admin</span>
                                    @break
                                @case('admin')
                                    <span class="badge bg-info px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-user-tie me-1"></i> Admin École</span>
                                    @break
                                @case('employe')
                                    <span class="badge bg-secondary px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-chalkboard-user me-1"></i> Employé</span>
                                    @break
                                @case('parent')
                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-people-roof me-1"></i> Parent</span>
                                    @break
                                @default
                                    <span class="badge bg-dark px-3 py-2 rounded-pill fw-bold">{{ $user->role }}</span>
                            @endswitch
                        </td>
                        <td>
                            @if($user->ecole)
                                <div class="fw-bold text-dark">{{ $user->ecole->name }}</div>
                                <small class="text-muted">ID: {{ $user->ecole_id }}</small>
                            @else
                                <span class="badge bg-light text-muted px-2 py-1 rounded small"><i class="fa-solid fa-gears me-1"></i> Système</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($user->is_active)
                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-circle-check me-1"></i> Actif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-ban me-1"></i> Suspendu</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                @if($user->id !== Auth::id())
                                    @if($user->is_active)
                                        <form action="{{ route('super-admin.users.suspend', $user->id) }}" method="POST" class="m-0" onsubmit="return confirm('Suspendre le compte de cet utilisateur ?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-warning rounded-pill px-3" title="Suspendre l'utilisateur">
                                                <i class="fa-solid fa-ban me-1"></i> Suspendre
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('super-admin.users.reactivate', $user->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3" title="Réactiver l'utilisateur">
                                                <i class="fa-solid fa-circle-check me-1"></i> Activer
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('super-admin.users.delete', $user->id) }}" method="POST" class="m-0" onsubmit="return confirm('ATTENTION : Supprimer définitivement cet utilisateur ? Cette opération est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" title="Supprimer définitivement">
                                            <i class="fa-solid fa-trash-can"></i> Supprimer
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small font-italic px-3"><i class="fa-solid fa-lock me-1"></i> Votre session</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-user-slash fs-2 mb-3"></i>
                            <p class="mb-0">Aucun utilisateur ne correspond à la recherche.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links() }}
    </div>
</div>
@endsection
