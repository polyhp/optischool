@extends('layouts.app')

@section('title', 'Gestion des Établissements - OptiSchool')
@section('page-title', 'Établissements')

@section('content')
<!-- Page Header Title block -->
<div class="d-flex align-items-center justify-content-between mb-4 pb-2">
    <div>
        <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-school text-primary me-2"></i>Gestion des Établissements</h3>
        <p class="text-muted mb-0 small">Activez, suspendez ou gérez l'intégralité des écoles enregistrées sur la plateforme.</p>
    </div>
</div>

<div class="card border-0 shadow rounded-4 p-4 mb-5" style="background: white; border: 1px solid #e2e8f0 !important;">
    <!-- Filters & Search Form -->
    <form action="{{ route('super-admin.schools') }}" method="GET" class="row g-3 align-items-center mb-4 pb-3 border-bottom">
        <div class="col-12 col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary" style="border: 2px solid #1572e8 !important; border-top-left-radius: 12px; border-bottom-left-radius: 12px;"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="search" class="form-control premium-input border-start-0" placeholder="Rechercher par nom, email, téléphone..." value="{{ $search }}" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
            </div>
        </div>
        <div class="col-12 col-md-3">
            <select name="plan" class="form-select premium-input" onchange="this.form.submit()">
                <option value="">Tous les forfaits</option>
                <option value="trial" {{ $plan === 'trial' ? 'selected' : '' }}>Essai Gratuit (Trial)</option>
                <option value="premium" {{ $plan === 'premium' ? 'selected' : '' }}>Premium</option>
            </select>
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn premium-btn premium-btn-primary px-4 flex-grow-1"><i class="fa-solid fa-filter me-2"></i>Filtrer</button>
            @if($search || $plan)
                <a href="{{ route('super-admin.schools') }}" class="btn btn-outline-secondary rounded-pill px-3 d-flex align-items-center justify-content-center" title="Réinitialiser"><i class="fa-solid fa-arrow-rotate-left"></i></a>
            @endif
        </div>
    </form>

    <!-- Table of Schools -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="table-light">
                    <th class="fw-bold py-3" style="width: 30%;">Établissement</th>
                    <th class="fw-bold py-3" style="width: 25%;">Contact & Support</th>
                    <th class="fw-bold py-3" style="width: 15%;">Forfait</th>
                    <th class="fw-bold py-3" style="width: 12%;">Créé le</th>
                    <th class="fw-bold py-3 text-center" style="width: 10%;">Statut</th>
                    <th class="fw-bold py-3 text-end" style="width: 8%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schools as $school)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                                    <i class="fa-solid fa-school fs-4"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 15.5px;">{{ $school->name }}</div>
                                    <small class="text-muted">ID: {{ $school->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small mb-1 text-dark"><i class="fa-regular fa-envelope text-secondary me-2"></i>{{ $school->email }}</div>
                            <div class="small text-secondary"><i class="fa-solid fa-phone text-secondary me-2"></i>{{ $school->phone ?? 'N/A' }}</div>
                        </td>
                        <td>
                            @if($school->plan === 'premium')
                                <span class="badge bg-crown text-white px-3 py-2 rounded-pill fw-bold" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);"><i class="fa-solid fa-crown me-1 text-warning"></i> Premium</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-circle-play me-1"></i> Essai Gratuit</span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ \Carbon\Carbon::parse($school->created_at)->format('d/m/Y') }}
                        </td>
                        <td class="text-center">
                            @if($school->is_active)
                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-circle-check me-1"></i> Actif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-ban me-1"></i> Suspendu</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                @if($school->is_active)
                                    <form action="{{ route('super-admin.schools.suspend', $school->id) }}" method="POST" class="m-0" onsubmit="return confirm('Êtes-vous sûr de vouloir suspendre cette école ? Tous ses utilisateurs perdront l\'accès à la plateforme.')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning rounded-pill px-3" title="Suspendre l'établissement">
                                            <i class="fa-solid fa-ban me-1"></i> Suspendre
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('super-admin.schools.reactivate', $school->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3" title="Réactiver l'établissement">
                                            <i class="fa-solid fa-circle-check me-1"></i> Réactiver
                                        </button>
                                    </form>
                                @endif

                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $school->id }}" title="Supprimer définitivement">
                                    <i class="fa-solid fa-trash-can"></i> Supprimer
                                </button>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $school->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $school->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel{{ $school->id }}"><i class="fa-solid fa-circle-exclamation me-2"></i>Avertissement de Sécurité</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-start py-3">
                                            <p class="mb-2">Vous êtes sur le point de supprimer définitivement l'établissement <strong>"{{ $school->name }}"</strong>.</p>
                                            <div class="alert alert-danger border-0 rounded-3 small">
                                                <i class="fa-solid fa-triangle-exclamation me-1"></i> <strong>Important :</strong> Cette action supprimera tous les utilisateurs, élèves, parents et données comptables liés à cette école. Cette opération est irréversible.
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                                            <form action="{{ route('super-admin.schools.delete', $school->id) }}" method="POST" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger rounded-pill px-4">Confirmer la suppression</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-school-circle-xmark fs-2 mb-3"></i>
                            <p class="mb-0">Aucun établissement ne correspond aux critères de recherche.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $schools->links() }}
    </div>
</div>
@endsection
