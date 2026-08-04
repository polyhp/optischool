@extends('layouts.app')

@section('title', 'Gestion des Employés')
@section('page-title', 'Gestion des Employés')

@section('content')
<div class="container-fluid py-4">
    @if (session('warning'))
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4" role="alert" style="border-left: 5px solid #f59e0b !important;">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-warning fs-5"></i>
                <div>{!! session('warning') !!}</div>
            </div>
        </div>
    @endif
    <div class="row g-4">
        <!-- Formulaires d'ajout -->
        <div class="col-12 col-lg-4">
            <!-- Ajouter un employé -->
            <div class="premium-card mb-4">
                <div class="premium-card-header bg-gradient bg-primary text-white">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-plus fs-5"></i>
                        <span>Créer un Employé</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('employes.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-600 text-secondary">Nom</label>
                            <input type="text" name="nom" class="form-control premium-input premium-input-blue-control" placeholder="Ex: ANAGO" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-600 text-secondary">Prénom</label>
                            <input type="text" name="prenom" class="form-control premium-input premium-input-blue-control" placeholder="Ex: Jean" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-600 text-secondary">Adresse Email (pour l'invitation)</label>
                            <input type="email" name="email" class="form-control premium-input premium-input-blue-control" placeholder="Ex: jean.anago@ecole.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-600 text-secondary">Salaire Mensuel (FCFA)</label>
                            <input type="number" name="salaire" class="form-control premium-input premium-input-blue-control" placeholder="Ex: 150000" min="0">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-600 text-secondary">Type d'Employé / Rôle</label>
                            <select name="idtypesemploye" class="form-select premium-input premium-input-blue-control" required>
                                <option value="">Choisir un rôle</option>
                                @foreach($typesemploye as $type)
                                    <option value="{{ $type->idtypesemploye }}">{{ $type->libelletypesemploye }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4" id="classe_select_container" style="display: none;">
                            <label class="form-label fw-600 text-secondary">Classe affectée (pour Enseignant)</label>
                            <select name="IdClasse" id="IdClasse" class="form-select premium-input premium-input-blue-control">
                                <option value="">Choisir une classe</option>
                                @foreach($classes as $cl)
                                    <option value="{{ $cl->IdClasse }}">{{ $cl->LibelleClasse }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 premium-btn premium-btn-primary">
                            <i class="fa-solid fa-save me-2"></i> Enregistrer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Ajouter un Type d'Employé -->
            <div class="premium-card">
                <div class="premium-card-header bg-gradient bg-success text-white">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-tags fs-5"></i>
                        <span>Rôles des Employés</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('employes.store-type') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-600 text-secondary">Nouveau Type / Rôle</label>
                            <div class="input-group">
                                <input type="text" name="libelletypesemploye" class="form-control premium-input premium-input-blue-control" placeholder="Ex: Enseignant" required>
                                <button type="submit" class="btn btn-success premium-btn text-white">Ajouter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table de liste des employés -->
        <div class="col-12 col-lg-8">
            <div class="premium-card h-100">
                <div class="premium-card-header bg-gradient bg-primary text-white">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-users fs-5"></i>
                        <span>Liste du Personnel</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table premium-table align-middle">
                            <thead>
                                <tr>
                                    <th>Nom & Prénom</th>
                                    <th>Sexe</th>
                                    <th>Téléphone</th>
                                    <th>Adresse</th>
                                    <th>Rôle</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employes as $emp)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($emp->nom . ' ' . $emp->prenom) }}&background=e2e8f0&color=475569&rounded=true" alt="Avatar" width="36" height="36">
                                                <div>
                                                    <span class="fw-bold d-block">{{ $emp->nom }}</span>
                                                    <span class="text-secondary small">{{ $emp->prenom }}</span>
                                                    @if($emp->user)
                                                        <span class="text-muted small d-block" style="font-size: 0.8rem;">
                                                            <i class="fa-regular fa-envelope me-1"></i>{{ $emp->user->email }}
                                                            @if($emp->user->activation_token)
                                                                <span class="badge bg-warning bg-opacity-10 text-warning ms-1 py-0 px-2 rounded-pill" style="font-size: 0.7rem; font-weight: 700;">Invité</span>
                                                            @else
                                                                <span class="badge bg-success bg-opacity-10 text-success ms-1 py-0 px-2 rounded-pill" style="font-size: 0.7rem; font-weight: 700;">Actif</span>
                                                            @endif
                                                        </span>
                                                    @endif
                                                    @if($emp->salaire)
                                                        <span class="badge bg-success bg-opacity-10 text-success mt-1 py-1 px-2 rounded-pill" style="font-size: 0.75rem; font-weight: 700;">Salaire : {{ number_format($emp->salaire->montant, 0, ',', ' ') }} F</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($emp->sexe == 'F')
                                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill"><i class="fa-solid fa-venus me-1"></i> F</span>
                                            @else
                                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill"><i class="fa-solid fa-mars me-1"></i> M</span>
                                            @endif
                                        </td>
                                        <td class="fw-medium text-secondary">{{ $emp->tel }}</td>
                                        <td class="text-secondary">{{ $emp->adresse ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill">
                                                {{ $emp->typeEmploye->libelletypesemploye ?? 'N/A' }}
                                                @if(strtolower($emp->typeEmploye->libelletypesemploye ?? '') == 'enseignant' && $emp->classe)
                                                    ({{ $emp->classe->LibelleClasse }})
                                                @endif
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="fa-solid fa-users d-block fs-3 mb-2 opacity-50"></i>
                                            Aucun employé enregistré.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        const rolesMap = {};
        @foreach($typesemploye as $type)
            rolesMap["{{ $type->idtypesemploye }}"] = "{{ strtolower($type->libelletypesemploye) }}";
        @endforeach

        $('select[name="idtypesemploye"]').on('change', function() {
            const val = $(this).val();
            if (rolesMap[val] === 'enseignant') {
                $('#classe_select_container').slideDown().find('select').prop('required', true);
            } else {
                $('#classe_select_container').slideUp().find('select').prop('required', false).val('');
            }
        });
    });
</script>
@endsection
