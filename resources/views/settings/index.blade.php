@extends('layouts.app')

@slot('title', 'Paramètres Système')

@section('page-title', 'Paramètres de Gestion')

@section('content')

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card premium-card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="settingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-3 fw-bold" id="year-tab" data-bs-toggle="tab" data-bs-target="#year-panel" type="button" role="tab" aria-controls="year-panel" aria-selected="true">
                    <i class="fa-solid fa-calendar me-2"></i>Années & Cycles
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="classes-tab" data-bs-toggle="tab" data-bs-target="#classes-panel" type="button" role="tab" aria-controls="classes-panel" aria-selected="false">
                    <i class="fa-solid fa-school me-2"></i>Niveaux & Classes
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="fees-tab" data-bs-toggle="tab" data-bs-target="#fees-panel" type="button" role="tab" aria-controls="fees-panel" aria-selected="false">
                    <i class="fa-solid fa-hand-holding-dollar me-2"></i>Frais & Tarifs
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="echeances-tab" data-bs-toggle="tab" data-bs-target="#echeances-panel" type="button" role="tab" aria-controls="echeances-panel" aria-selected="false">
                    <i class="fa-solid fa-calendar-check me-2"></i>Échéances
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="evals-tab" data-bs-toggle="tab" data-bs-target="#evals-panel" type="button" role="tab" aria-controls="evals-panel" aria-selected="false">
                    <i class="fa-solid fa-file-signature me-2"></i>Types Évaluations
                </button>
            </li>
            @if(Auth::user()->role === 'admin')
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="school-tab" data-bs-toggle="tab" data-bs-target="#school-panel" type="button" role="tab" aria-controls="school-panel" aria-selected="false">
                    <i class="fa-solid fa-graduation-cap me-2"></i>Mon École
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="payments_gateway-tab" data-bs-toggle="tab" data-bs-target="#payments_gateway-panel" type="button" role="tab" aria-controls="payments_gateway-panel" aria-selected="false">
                    <i class="fa-solid fa-credit-card me-2"></i>Paiements en Ligne & Retraits
                </button>
            </li>
            @endif
        </ul>

        <!-- Tab contents -->
        <div class="tab-content p-4" id="settingsTabsContent">
            
            <!-- PANEL 1: YEARS & CYCLES -->
            <div class="tab-pane fade show active" id="year-panel" role="tabpanel" aria-labelledby="year-tab">
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <div class="p-3 border rounded-4 bg-light shadow-sm">
                            <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-toggle-on me-2"></i>Année Scolaire Active</h6>
                            @if(Auth::user()->role === 'admin')
                                <p class="small text-muted mb-3">Le sélecteur du header permet de <strong>consulter</strong> une autre année. Seule l'année définie ici autorise les ajouts et modifications.</p>
                                <form action="{{ route('settings.update-active-year') }}" method="POST" id="set-active-year-form" data-allow-inactive-year>
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-secondary">Choisir l'année en cours</label>
                                        <select name="currentYear" class="form-select premium-input" required>
                                            @foreach($annees as $an)
                                                <option value="{{ $an->IdAnneeScolaire }}" {{ ($activeYearLibelle && $an->libelle === $activeYearLibelle) || (!$activeYearLibelle && $an->IdAnneeScolaire == $currentYearId) ? 'selected' : '' }}>
                                                    {{ $an->libelle }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn premium-btn premium-btn-primary w-100"><i class="fa-solid fa-circle-check me-2"></i>Appliquer</button>
                                </form>
                            @else
                                <p class="small text-muted mb-0">
                                    <i class="fa-solid fa-lock me-1"></i>
                                    Seul l'administrateur peut définir l'année scolaire active.
                                </p>
                            @endif
                            @if($activeYearLibelle)
                                <p class="small text-muted mb-0 {{ Auth::user()->role === 'admin' ? 'mt-3' : 'mt-2' }}">
                                    <i class="fa-solid fa-check-circle text-success me-1"></i>
                                    Année active enregistrée : <strong>{{ $activeYearLibelle }}</strong>
                                </p>
                            @endif
                        </div>

                        <div class="p-3 border rounded-4 bg-light shadow-sm mt-4">
                            <h6 class="fw-bold text-success mb-3"><i class="fa-solid fa-calendar-plus me-2"></i>Créer une Année Scolaire</h6>
                            <form action="{{ route('settings.store-year') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Libellé (ex: 2024-2025)</label>
                                    <input type="text" name="libelle" class="form-control premium-input" placeholder="2024-2025" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold text-secondary">Date Début</label>
                                        <input type="date" name="date_debut" class="form-control premium-input" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold text-secondary">Date Fin</label>
                                        <input type="date" name="date_fin" class="form-control premium-input" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn premium-btn btn-success w-100"><i class="fa-solid fa-plus me-2"></i>Ajouter</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 border rounded-4 bg-light shadow-sm">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-arrows-spin me-2"></i>Créer un Cycle Scolaire</h6>
                            <form action="{{ route('settings.store-cycle') }}" method="POST" class="mb-4">
                                @csrf
                                <div class="row g-2">
                                    <div class="col-9">
                                        <input type="text" name="cycle" class="form-control premium-input" placeholder="MATERNELLE, PRIMAIRE, SECONDAIRE..." required>
                                    </div>
                                    <div class="col-3">
                                        <button type="submit" class="btn premium-btn premium-btn-primary w-100"><i class="fa-solid fa-plus"></i></button>
                                    </div>
                                </div>
                            </form>

                            <h6 class="fw-bold text-secondary mb-2">Cycles Enregistrés</h6>
                            <ul class="list-group">
                                @foreach($cycles as $cyc)
                                    <li class="list-group-item d-flex justify-content-between align-items-center bg-white rounded-3 mb-2 border">
                                        <div>
                                            <span class="fw-bold text-dark">{{ $cyc->cycle }}</span>
                                            @if($cyc->ecole_id === null)
                                                <span class="badge bg-info-subtle text-info ms-2" style="font-size: 0.75rem;">Global</span>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-secondary rounded-pill font-monospace">ID: {{ $cyc->idcycle }}</span>
                                            @if($cyc->ecole_id !== null)
                                                <button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle p-1" data-bs-toggle="modal" data-bs-target="#editCycleModal{{ $cyc->idcycle }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form action="{{ route('settings.destroy-cycle', $cyc->idcycle) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cycle ?')" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle p-1">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </li>

                                    @if($cyc->ecole_id !== null)
                                        <div class="modal fade" id="editCycleModal{{ $cyc->idcycle }}" tabindex="-1" aria-labelledby="editCycleModalLabel{{ $cyc->idcycle }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow rounded-4">
                                                    <div class="modal-header border-0 bg-light p-3">
                                                        <h6 class="modal-title fw-bold text-dark" id="editCycleModalLabel{{ $cyc->idcycle }}">
                                                            <i class="fa-solid fa-arrows-spin text-primary me-2"></i>Modifier le Cycle
                                                        </h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('settings.update-cycle', $cyc->idcycle) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-secondary">Nom du Cycle</label>
                                                                <input type="text" name="cycle" class="form-control premium-input" value="{{ $cyc->cycle }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end gap-2">
                                                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                                                            <button type="submit" class="btn premium-btn premium-btn-primary rounded-pill px-4"><i class="fa-solid fa-circle-check me-2"></i>Enregistrer</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 2: LEVELS & CLASSES -->
            <div class="tab-pane fade" id="classes-panel" role="tabpanel" aria-labelledby="classes-tab">
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <div class="p-3 border rounded-4 bg-light shadow-sm mb-4">
                            <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-layer-group me-2"></i>Créer un Niveau d'Étude</h6>
                            <form action="{{ route('settings.store-niveau') }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <label class="form-label small fw-bold text-secondary">Code (ex: CM2)</label>
                                        <input type="text" name="code" class="form-control premium-input" placeholder="CM2" required>
                                    </div>
                                    <div class="col-8">
                                        <label class="form-label small fw-bold text-secondary">Libellé</label>
                                        <input type="text" name="libelle" class="form-control premium-input" placeholder="Cours Moyen 2e année" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Cycle</label>
                                    <select name="idcycle" class="form-select premium-input" required>
                                        <option value="">Sélectionner le cycle</option>
                                        @foreach($cycles as $cyc)
                                            <option value="{{ $cyc->idcycle }}">{{ $cyc->cycle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn premium-btn premium-btn-primary w-100"><i class="fa-solid fa-plus me-2"></i>Créer le niveau</button>
                            </form>
                        </div>

                        <div class="p-3 border rounded-4 bg-light shadow-sm">
                            <h6 class="fw-bold text-secondary mb-2">Niveaux Enregistrés</h6>
                            <div style="max-height: 250px; overflow-y: auto;">
                                <table class="table table-sm table-hover bg-white rounded shadow-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-2">Code</th>
                                            <th>Libellé</th>
                                            <th>Cycle</th>
                                            <th class="text-end pe-3">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($niveaux as $niv)
                                            <tr>
                                                <td class="ps-2 fw-bold text-primary">{{ $niv->Code }}</td>
                                                <td>{{ $niv->Libelle }}</td>
                                                <td><span class="badge bg-secondary">{{ $niv->cycle?->cycle }}</span></td>
                                                <td class="text-end pe-3">
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#editNiveauModal{{ $niv->IdNiveau }}">
                                                        <i class="fa-solid fa-pen-to-square me-1"></i> Modifier
                                                    </button>
                                                </td>
                                                @push('modals')
                                                <!-- Edit Niveau Modal -->
                                                <div class="modal fade" id="editNiveauModal{{ $niv->IdNiveau }}" tabindex="-1" aria-labelledby="editNiveauModalLabel{{ $niv->IdNiveau }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered text-start">
                                                        <div class="modal-content modal-premium border-0 shadow-lg text-start">
                                                            <div class="modal-header modal-header-premium bg-gradient-blue text-white">
                                                                <h5 class="modal-title fw-bold text-white" id="editNiveauModalLabel{{ $niv->IdNiveau }}"><i class="fa-solid fa-edit me-2"></i>Modifier le Niveau</h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form action="{{ route('settings.update-niveau', $niv->IdNiveau) }}" method="POST">
                                                                @csrf
                                                                <div class="modal-body p-4">
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-secondary">Code (ex: CM2)</label>
                                                                        <input type="text" name="code" class="form-control premium-input premium-input-blue-control" value="{{ $niv->Code }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-secondary">Libellé</label>
                                                                        <input type="text" name="libelle" class="form-control premium-input premium-input-blue-control" value="{{ $niv->Libelle }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-secondary">Cycle</label>
                                                                        <select name="idcycle" class="form-select premium-input premium-input-blue-control" required>
                                                                            @foreach($cycles as $cyc)
                                                                                <option value="{{ $cyc->idcycle }}" {{ $niv->idcycle == $cyc->idcycle ? 'selected' : '' }}>{{ $cyc->cycle }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end gap-2">
                                                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                                                                    <button type="submit" class="btn premium-btn premium-btn-primary rounded-pill px-4"><i class="fa-solid fa-circle-check me-2"></i>Enregistrer</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endpush                     </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 border rounded-4 bg-light shadow-sm mb-4">
                            <h6 class="fw-bold text-success mb-3"><i class="fa-solid fa-users-rectangle me-2"></i>Créer une Classe physique</h6>
                            <form action="{{ route('settings.store-classe') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Nom / Libellé de la classe (ex: CM2-B)</label>
                                    <input type="text" name="libelle" class="form-control premium-input" placeholder="CM2-B" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Rattacher au Niveau d'Étude</label>
                                    <select name="niveau_id" class="form-select premium-input" required>
                                        <option value="">Sélectionner le niveau</option>
                                        @foreach($niveaux as $niv)
                                            <option value="{{ $niv->IdNiveau }}">{{ $niv->Libelle }} ({{ $niv->Code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn premium-btn btn-success w-100"><i class="fa-solid fa-plus me-2"></i>Créer la classe</button>
                            </form>
                        </div>

                        <div class="p-3 border rounded-4 bg-light shadow-sm">
                            <h6 class="fw-bold text-secondary mb-2">Classes Actuelles</h6>
                            <div style="max-height: 250px; overflow-y: auto;">
                                <table class="table table-sm table-hover bg-white rounded shadow-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-2">Classe</th>
                                            <th>Niveau associé</th>
                                            <th class="text-end pe-3">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($classes as $cl)
                                            <tr>
                                                <td class="ps-2 fw-bold text-dark">{{ $cl->LibelleClasse }}</td>
                                                <td>{{ $cl->niveau?->Libelle }}</td>
                                                <td class="text-end pe-3">
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#editClasseModal{{ $cl->IdClasse }}">
                                                        <i class="fa-solid fa-pen-to-square me-1"></i> Modifier
                                                    </button>
                                                </td>
                                                @push('modals')
                                                <!-- Edit Classe Modal -->
                                                <div class="modal fade" id="editClasseModal{{ $cl->IdClasse }}" tabindex="-1" aria-labelledby="editClasseModalLabel{{ $cl->IdClasse }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered text-start">
                                                        <div class="modal-content modal-premium border-0 shadow-lg text-start">
                                                            <div class="modal-header modal-header-premium bg-gradient-blue text-white">
                                                                <h5 class="modal-title fw-bold text-white" id="editClasseModalLabel{{ $cl->IdClasse }}"><i class="fa-solid fa-edit me-2"></i>Modifier la Classe</h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form action="{{ route('settings.update-classe', $cl->IdClasse) }}" method="POST">
                                                                @csrf
                                                                <div class="modal-body p-4">
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-secondary">Nom / Libellé de la classe (ex: CM2-B)</label>
                                                                        <input type="text" name="libelle" class="form-control premium-input premium-input-blue-control" value="{{ $cl->LibelleClasse }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-secondary">Rattacher au Niveau d'Étude</label>
                                                                        <select name="niveau_id" class="form-select premium-input premium-input-blue-control" required>
                                                                            @foreach($niveaux as $niv)
                                                                                <option value="{{ $niv->IdNiveau }}" {{ $cl->IdNiveau == $niv->IdNiveau ? 'selected' : '' }}>{{ $niv->Libelle }} ({{ $niv->Code }})</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end gap-2">
                                                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                                                                    <button type="submit" class="btn premium-btn premium-btn-primary rounded-pill px-4"><i class="fa-solid fa-circle-check me-2"></i>Enregistrer</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endpush                             
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 3: FEES & TRANCHES -->
            <div class="tab-pane fade" id="fees-panel" role="tabpanel" aria-labelledby="fees-tab">
                <div class="card premium-card border-0 shadow-sm mb-4">
                    <div class="premium-card-header bg-gradient bg-primary">
                        <span><i class="fa-solid fa-gears me-2"></i>Gestion des Types de Paiements</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-12 col-md-5 border-end">
                                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-circle-plus me-2 text-primary"></i>Nouveau Type de Paiement</h6>
                                <form action="{{ route('paiements.types-paiement.store') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-secondary">Libellé du Type de Paiement</label>
                                        <input type="text" name="LibelleTypePaiement" class="form-control premium-input premium-input-blue-control text-uppercase" placeholder="Ex: CANTINE, ASSURANCE..." required>
                                    </div>
                                    <div class="form-check form-switch mb-4">
                                        <input class="form-check-input" type="checkbox" id="IsPrincipal" name="IsPrincipal" value="1" style="cursor: pointer;">
                                        <label class="form-check-label fw-bold text-dark small" for="IsPrincipal" style="cursor: pointer;">Définir comme Type Principal</label>
                                    </div>
                                    <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-2"><i class="fa-solid fa-save me-2"></i>Enregistrer le Type</button>
                                </form>
                            </div>
                            <div class="col-12 col-md-7">
                                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-tags me-2 text-primary"></i>Types de Paiement Enregistrés</h6>
                                <div class="row g-3">
                                    <div class="col-12 col-sm-6">
                                        <div class="p-3 bg-light rounded-4 border-start border-4 border-success h-100 shadow-sm">
                                            <span class="fw-bold text-success text-uppercase small d-block mb-2"><i class="fa-solid fa-star me-1"></i>Types Principaux</span>
                                            <ul class="list-group list-group-flush bg-transparent">
                                                @foreach($typesPaiement->where('IsPrincipal', 1) as $tp)
                                                    <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center text-dark fw-semibold border-0">
                                                        <span class="d-flex align-items-center">
                                                            <i class="fa-solid fa-circle-check text-success me-2 small"></i>{{ $tp->LibelleTypePaiement }}
                                                        </span>
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-link text-primary p-1 edit-type-btn"
                                                                    data-id="{{ $tp->IdTypePaiement }}"
                                                                    data-libelle="{{ $tp->LibelleTypePaiement }}"
                                                                    data-principal="{{ $tp->IsPrincipal }}">
                                                                <i class="fa-solid fa-pen" style="font-size: 13px;"></i>
                                                            </button>
                                                            @if(strtoupper($tp->LibelleTypePaiement) !== 'SCOLARITE')
                                                                <form action="{{ route('paiements.types-paiement.delete', $tp->IdTypePaiement) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous supprimer ce type de paiement ?');">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-link text-danger p-1">
                                                                        <i class="fa-solid fa-trash-can" style="font-size: 13px;"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="p-3 bg-light rounded-4 border-start border-4 border-secondary h-100 shadow-sm">
                                            <span class="fw-bold text-secondary text-uppercase small d-block mb-2"><i class="fa-solid fa-tag me-1"></i>Types Secondaires</span>
                                            <ul class="list-group list-group-flush bg-transparent" style="max-height: 220px; overflow-y: auto;">
                                                @forelse($typesPaiement->where('IsPrincipal', 0) as $tp)
                                                    <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center text-dark border-0">
                                                        <span class="d-flex align-items-center">
                                                            <i class="fa-solid fa-circle text-muted me-2 small" style="font-size: 8px;"></i>{{ $tp->LibelleTypePaiement }}
                                                        </span>
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-link text-primary p-1 edit-type-btn"
                                                                    data-id="{{ $tp->IdTypePaiement }}"
                                                                    data-libelle="{{ $tp->LibelleTypePaiement }}"
                                                                    data-principal="{{ $tp->IsPrincipal }}">
                                                                <i class="fa-solid fa-pen" style="font-size: 13px;"></i>
                                                            </button>
                                                            <form action="{{ route('paiements.types-paiement.delete', $tp->IdTypePaiement) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous supprimer ce type de paiement ?');">
                                                                @csrf
                                                                <button type="submit" class="btn btn-link text-danger p-1">
                                                                    <i class="fa-solid fa-trash-can" style="font-size: 13px;"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </li>
                                                @empty
                                                    <li class="list-group-item bg-transparent text-muted py-2 border-0 small">Aucun type secondaire défini</li>
                                                @endforelse
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-12">
                        <div class="p-3 border rounded-4 bg-light shadow-sm">
                            <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-table me-2"></i>Grille des Scolarités par Niveau (Année courante)</h6>
                            <form action="{{ route('settings.store-scolarite') }}" method="POST">
                                @csrf
                                <div class="table-responsive">
                                    <table class="table table-bordered bg-white align-middle mb-3">
                                        <thead class="table-primary text-light">
                                            <tr>
                                                <th class="ps-3 fw-bold text-uppercase" style="min-width: 120px; font-size: 12px; letter-spacing: 0.5px; padding: 14px 10px;">Niveau</th>
                                                @foreach($typesPaiement as $tp)
                                                    <th class="text-center text-uppercase fw-bold" style="min-width: 190px; font-size: 12px; letter-spacing: 0.5px; padding: 14px 10px;">
                                                        <i class="fa-solid fa-wallet me-1 opacity-75"></i> {{ $tp->LibelleTypePaiement }} (FCFA)
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if($niveaux->isEmpty())
                                            <tr>
                                                <td colspan="{{ max(1, 1 + $typesPaiement->count()) }}" class="text-center text-muted py-5">
                                                    Aucune fiche de niveau n'est encore configurée pour cette école.<br>
                                                    Veuillez créer un niveau dans l'onglet «Niveaux» avant de saisir les montants de scolarité.
                                                </td>
                                            </tr>
                                        @else
                                            @foreach($niveaux as $niv)
                                                <tr>
                                                    <td class="ps-3 fw-extrabold text-primary font-monospace" style="font-size: 15px;">{{ $niv->Code }}</td>
                                                    @foreach($typesPaiement as $tp)
                                                        @php
                                                            $montant = $fraisGrouped[$niv->IdNiveau][$tp->IdTypePaiement] ?? '';
                                                            if ($montant == 0) {
                                                                $montant = '';
                                                            }
                                                        @endphp
                                                        <td style="min-width: 190px; padding: 10px 8px;">
                                                            <div class="input-group">
                                                                <input type="number" 
                                                                       name="frais[{{ $niv->IdNiveau }}][{{ $tp->IdTypePaiement }}]" 
                                                                       class="form-control premium-input text-end font-monospace fw-bold" 
                                                                       value="{{ $montant }}" 
                                                                       placeholder="0" 
                                                                       style="font-size: 15px; padding: 10px 14px; border: 1.5px solid #1572e8; border-radius: 10px; color: #1e3a8a; background-color: #f8fafc; transition: all 0.2s;"
                                                                       onfocus="this.style.backgroundColor='#fff'; this.style.boxShadow='0 0 0 4px rgba(21, 114, 232, 0.15)'"
                                                                       onblur="this.style.backgroundColor='#f8fafc'; this.style.boxShadow='none'">
                                                            </div>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn premium-btn premium-btn-primary px-4"><i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer les montants</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 4: ÉCHÉANCES -->
            <div class="tab-pane fade" id="echeances-panel" role="tabpanel" aria-labelledby="echeances-tab">
                <div class="row g-4">
                    <div class="col-12 col-lg-4">
                        <div class="p-4 border rounded-4 bg-light shadow-sm h-100">
                            <h5 class="fw-bold text-success mb-1"><i class="fa-solid fa-calendar-plus me-2"></i>Nouvelle Échéance</h5>
                            <p class="text-muted small mb-4">Définissez les tranches de paiement par niveau (max. 3 tranches par niveau).</p>
                            <form action="{{ route('settings.store-tranche') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Niveau d'Étude</label>
                                    <select name="niveau_id" class="form-select premium-input" required>
                                        <option value="">Sélectionner un niveau</option>
                                        @foreach($niveaux as $niv)
                                            <option value="{{ $niv->IdNiveau }}">{{ $niv->Libelle }} ({{ $niv->Code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Montant de la tranche (FCFA)</label>
                                    <input type="number" name="montant" class="form-control premium-input" placeholder="ex: 15000" min="1" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary">Date limite de paiement</label>
                                    <input type="date" name="date_limite" class="form-control premium-input" required>
                                </div>
                                <button type="submit" class="btn premium-btn btn-success w-100 py-2"><i class="fa-solid fa-plus me-2"></i>Créer l'échéance</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-12 col-lg-8">
                        <div class="card premium-card border-0 shadow-sm h-100">
                            <div class="premium-card-header bg-gradient bg-primary d-flex justify-content-between align-items-center">
                                <span><i class="fa-solid fa-calendar-days me-2"></i>Échéancier de l'année en cours</span>
                                <span class="badge bg-white text-primary rounded-pill px-3 py-2">{{ $niveaux->count() }} niveau(x)</span>
                            </div>
                            <div class="card-body p-4">
                                @if($niveaux->isEmpty())
                                    <div class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-layer-group fs-2 mb-2 d-block text-secondary"></i>
                                        Aucun niveau configuré. Créez d'abord des niveaux dans l'onglet « Niveaux & Classes ».
                                    </div>
                                @else
                                    <div class="row g-3">
                                        @foreach($niveaux as $niv)
                                            @php
                                                $nivTranches = $tranches->get($niv->IdNiveau) ?? collect();
                                                $scolariteType = $typesPaiement->firstWhere('LibelleTypePaiement', 'SCOLARITE');
                                                $scolariteTotal = $scolariteType
                                                    ? ($fraisGrouped[$niv->IdNiveau][$scolariteType->IdTypePaiement] ?? 0)
                                                    : 0;
                                            @endphp
                                            <div class="col-12 col-md-6">
                                                <div class="p-3 border rounded-4 bg-light shadow-sm h-100">
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <div>
                                                            <h6 class="fw-bold text-dark mb-0">{{ $niv->Libelle }}</h6>
                                                            <span class="badge bg-primary-subtle text-primary rounded-pill mt-1">{{ $niv->Code }}</span>
                                                        </div>
                                                        <span class="badge {{ $nivTranches->count() >= 3 ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill">
                                                            {{ $nivTranches->count() }}/3 tranches
                                                        </span>
                                                    </div>
                                                    @if($scolariteTotal > 0)
                                                        <p class="small text-muted mb-2">Scolarité totale : <strong class="font-monospace">{{ number_format($scolariteTotal, 0, '.', '.') }} FCFA</strong></p>
                                                    @endif
                                                    @if($nivTranches->count() > 0)
                                                        <ul class="list-group list-group-flush bg-transparent">
                                                            @foreach($nivTranches as $idx => $t)
                                                                <li class="list-group-item bg-white rounded-3 mb-2 border d-flex justify-content-between align-items-center px-3 py-2">
                                                                    <div>
                                                                        <span class="badge bg-primary rounded-pill me-2">T{{ $idx + 1 }}</span>
                                                                        <span class="fw-bold font-monospace">{{ number_format($t->MontantTranche, 0, '.', '.') }} F</span>
                                                                        <span class="text-muted small ms-2"><i class="fa-solid fa-clock me-1"></i>{{ date('d/m/Y', strtotime($t->DateLimitePaiement)) }}</span>
                                                                    </div>
                                                                    <form action="{{ route('settings.destroy-tranche', $t->IdTranche) }}" method="POST" onsubmit="return confirm('Supprimer cette échéance ?');">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0 border-0"><i class="fa-solid fa-trash-can"></i></button>
                                                                    </form>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p class="text-muted small mb-0"><i class="fa-solid fa-circle-info me-1"></i>Aucune échéance définie pour ce niveau.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 5: EVALUATION TYPES -->
            <div class="tab-pane fade" id="evals-panel" role="tabpanel" aria-labelledby="evals-tab">
                <div class="row g-4">
                    <div class="col-12 col-md-5">
                        <div class="p-3 border rounded-4 bg-light shadow-sm">
                            <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-file-circle-plus me-2"></i>Nouveau Type d'Évaluation</h6>
                            <form action="{{ route('settings.store-type-evaluation') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Libellé de l'Évaluation (ex: Composition 1)</label>
                                    <input type="text" name="libelle" class="form-control premium-input" placeholder="COMPOSITION 1" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary mb-2">Sélectionner les Cycles Concernés</label>
                                    @foreach($cycles as $cyc)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="cycles[]" value="{{ $cyc->idcycle }}" id="cycleCheck{{ $cyc->idcycle }}">
                                            <label class="form-check-label text-dark fw-semibold" for="cycleCheck{{ $cyc->idcycle }}">
                                                {{ $cyc->cycle }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn premium-btn premium-btn-primary w-100"><i class="fa-solid fa-plus me-2"></i>Créer l'évaluation</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-12 col-md-7">
                        <div class="p-3 border rounded-4 bg-light shadow-sm">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-signature me-2"></i>Types d'Évaluation Actuels</h6>
                            <div class="table-responsive">
                                <table class="table premium-table align-middle bg-white rounded shadow-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-2">Libellé</th>
                                            <th>Codes Cycles associés</th>
                                            <th class="text-end pe-2">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($typesEvaluation as $te)
                                            <tr>
                                                <td class="ps-2 fw-bold text-dark">
                                                    {{ $te->libelle_type_evaluation }}
                                                    @if($te->ecole_id === null)
                                                        <span class="badge bg-info-subtle text-info ms-2" style="font-size: 0.75rem;">Global</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @foreach(explode('-', $te->cycles) as $cId)
                                                        @php $cycleObj = $cycles->firstWhere('idcycle', $cId); @endphp
                                                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill fw-bold">
                                                            {{ $cycleObj ? $cycleObj->cycle : 'Cycle '.$cId }}
                                                        </span>
                                                    @endforeach
                                                </td>
                                                <td class="text-end pe-2">
                                                    @if($te->ecole_id !== null)
                                                        <button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle p-1" data-bs-toggle="modal" data-bs-target="#editTeModal{{ $te->id_type_evaluation }}">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </button>
                                                        <form action="{{ route('settings.destroy-type-evaluation', $te->id_type_evaluation) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce type d\'évaluation ?')" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle p-1">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-muted small">Système</span>
                                                    @endif
                                                </td>
                                            </tr>

                                            @if($te->ecole_id !== null)
                                                <div class="modal fade" id="editTeModal{{ $te->id_type_evaluation }}" tabindex="-1" aria-labelledby="editTeModalLabel{{ $te->id_type_evaluation }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow rounded-4">
                                                            <div class="modal-header border-0 bg-light p-3">
                                                                <h6 class="modal-title fw-bold text-dark" id="editTeModalLabel{{ $te->id_type_evaluation }}">
                                                                    <i class="fa-solid fa-file-signature text-primary me-2"></i>Modifier le Type d'Évaluation
                                                                </h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form action="{{ route('settings.update-type-evaluation', $te->id_type_evaluation) }}" method="POST">
                                                                @csrf
                                                                <div class="modal-body p-4">
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-secondary">Libellé</label>
                                                                        <input type="text" name="libelle" class="form-control premium-input" value="{{ $te->libelle_type_evaluation }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-secondary mb-2">Sélectionner les Cycles Concernés</label>
                                                                        @php $teCycles = explode('-', $te->cycles); @endphp
                                                                        @foreach($cycles as $cyc)
                                                                            <div class="form-check mb-2">
                                                                                <input class="form-check-input" type="checkbox" name="cycles[]" value="{{ $cyc->idcycle }}" id="editCycleCheck{{ $te->id_type_evaluation }}_{{ $cyc->idcycle }}" {{ in_array($cyc->idcycle, $teCycles) ? 'checked' : '' }}>
                                                                                <label class="form-check-label text-dark fw-semibold" for="editCycleCheck{{ $te->id_type_evaluation }}_{{ $cyc->idcycle }}">
                                                                                    {{ $cyc->cycle }}
                                                                                </label>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end gap-2">
                                                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                                                                    <button type="submit" class="btn premium-btn premium-btn-primary rounded-pill px-4"><i class="fa-solid fa-circle-check me-2"></i>Enregistrer</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted py-4">Aucun type d'évaluation défini</td>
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

            @if(Auth::user()->role === 'admin')
            <!-- PANEL 6: MON ECOLE -->
            <div class="tab-pane fade" id="school-panel" role="tabpanel" aria-labelledby="school-tab">
                <div class="row g-4">
                    <!-- Formulaire des Informations Générales -->
                    <div class="col-12 col-md-7">
                        <div class="p-4 border rounded-4 bg-light shadow-sm">
                            <h6 class="fw-bold text-primary mb-4">
                                <i class="fa-solid fa-school me-2"></i>Informations de l'Établissement
                            </h6>
                            <form action="{{ route('settings.update-school') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Nom de l'école</label>
                                    <input type="text" name="name" class="form-control premium-input" value="{{ $ecole->name ?? '' }}" required placeholder="Ex: École Privée OptiSchool">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Adresse Email</label>
                                    <input type="email" name="email" class="form-control premium-input" value="{{ $ecole->email ?? '' }}" placeholder="Ex: contact@ecole.com">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary">Numéro de Téléphone</label>
                                    <input type="text" name="phone" class="form-control premium-input" value="{{ $ecole->phone ?? '' }}" placeholder="Ex: +229 90 90 90 90">
                                </div>
                                <button type="submit" class="btn premium-btn premium-btn-primary w-100">
                                    <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer les modifications
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Formulaire de Logo -->
                    <div class="col-12 col-md-5">
                        <div class="p-4 border rounded-4 bg-light shadow-sm d-flex flex-column align-items-center justify-content-center text-center h-100">
                            <h6 class="fw-bold text-dark mb-4 w-100 text-start">
                                <i class="fa-solid fa-image me-2"></i>Logo de l'Établissement
                            </h6>
                            
                            <div class="mb-4">
                                @if($ecole && $ecole->logo)
                                    <img src="{{ asset('storage/' . $ecole->logo) }}" alt="Logo" class="img-thumbnail rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center shadow-sm" style="width: 150px; height: 150px;">
                                        <i class="fa-solid fa-graduation-cap text-secondary" style="font-size: 4rem;"></i>
                                    </div>
                                @endif
                            </div>

                            <form action="{{ route('admin.logo') }}" method="POST" enctype="multipart/form-data" class="w-100">
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary mb-2">Choisir un nouveau logo</label>
                                    <input type="file" name="logo" class="form-control premium-input" accept="image/*" required>
                                    <div class="form-text text-muted small mt-2">Format supporté : PNG, JPG, JPEG (Max: 2Mo)</div>
                                </div>
                                <button type="submit" class="btn premium-btn premium-btn-secondary w-100">
                                    <i class="fa-solid fa-upload me-2"></i>Mettre à jour le logo
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 7: PAYMENTS & WITHDRAWALS -->
            <div class="tab-pane fade" id="payments_gateway-panel" role="tabpanel" aria-labelledby="payments_gateway-tab">
                <div class="row g-4">
                    <!-- Formulaire de Configuration des clés -->
                    <div class="col-12 col-lg-6">
                        <div class="p-4 border rounded-4 bg-light shadow-sm h-100">
                            <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-gears me-2"></i>Configuration Passerelle FedaPay</h5>
                            <p class="small text-muted mb-4">Renseignez vos clés API de l'école FedaPay pour permettre aux parents de régler les frais en ligne et pouvoir effectuer des retraits directs.</p>

                            <form action="{{ route('settings.update-payment-settings') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Environnement</label>
                                    <select name="fedapay_environment" class="form-select premium-input" required>
                                        <option value="sandbox" {{ ($ecole->fedapay_environment ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Test (Sandbox)</option>
                                        <option value="live" {{ ($ecole->fedapay_environment ?? '') === 'live' ? 'selected' : '' }}>Réel (Live)</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Clé Publique FedaPay</label>
                                    <input type="text" name="fedapay_public_key" class="form-control premium-input font-monospace" value="{{ $ecole->fedapay_public_key }}" placeholder="pk_sandbox_...">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Clé Secrète FedaPay</label>
                                    <input type="password" name="fedapay_secret_key" class="form-control premium-input font-monospace" value="{{ $ecole->fedapay_secret_key }}" placeholder="sk_sandbox_...">
                                </div>

                                <button type="submit" class="btn premium-btn premium-btn-primary w-100 mt-2"><i class="fa-solid fa-save me-2"></i>Enregistrer les paramètres</button>
                            </form>
                        </div>
                    </div>

                    <!-- Retraits & Solde -->
                    <div class="col-12 col-lg-6">
                        <div class="p-4 border rounded-4 bg-light shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-wallet me-2"></i>Portefeuille Mobile Money</h5>
                                
                                <div class="card border-0 rounded-4 bg-success bg-gradient text-white p-4 mb-4 shadow-sm">
                                    <span class="small opacity-75">Solde FedaPay</span>
                                    <h2 class="fw-bold font-monospace mt-1 mb-0">
                                        @if($fedapayBalance !== null)
                                            {{ number_format($fedapayBalance, 0, ',', ' ') }} <span class="fs-6">FCFA</span>
                                        @else
                                            <span class="fs-6 opacity-75">Non configuré ou indisponible</span>
                                        @endif
                                    </h2>
                                </div>

                                @if($fedapayBalance !== null)
                                    <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-money-bill-transfer me-2"></i>Initier un Retrait (Payout)</h6>
                                    <form action="{{ route('payout.store') }}" method="POST">
                                        @csrf
                                        <div class="row g-2 mb-3">
                                            <div class="col-12 col-sm-6">
                                                <label class="form-label small fw-bold text-secondary">Opérateur</label>
                                                <select name="mode" class="form-select premium-input" required>
                                                    <option value="mtn">MTN Mobile Money</option>
                                                    <option value="moov">Moov Money</option>
                                                    <option value="celtiis">Celtiis Cash</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label class="form-label small fw-bold text-secondary">Numéro de téléphone</label>
                                                <input type="text" name="phone_number" class="form-control premium-input font-monospace" placeholder="97000000" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-secondary">Montant à retirer (FCFA)</label>
                                            <input type="number" name="amount" min="100" max="{{ $fedapayBalance }}" class="form-control premium-input font-monospace" required>
                                        </div>
                                        <button type="submit" class="btn premium-btn btn-success w-100"><i class="fa-solid fa-paper-plane me-2"></i>Lancer le transfert</button>
                                    </form>
                                @else
                                    <div class="alert alert-secondary border-0 rounded-4 text-center mb-0">
                                        <i class="fa-solid fa-lock me-2"></i>
                                        Configurez des clés valides pour débloquer les retraits.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Historique des retraits -->
                    <div class="col-12">
                        <div class="p-4 border rounded-4 bg-light shadow-sm">
                            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-clock-rotate-left me-2"></i>Historique des Retraits</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle bg-white rounded-3 overflow-hidden border">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="fw-bold small text-secondary">Date</th>
                                            <th class="fw-bold small text-secondary">Montant</th>
                                            <th class="fw-bold small text-secondary">Opérateur & Numéro</th>
                                            <th class="fw-bold small text-secondary text-center">Statut</th>
                                            <th class="fw-bold small text-secondary">Référence FedaPay</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($payouts as $payout)
                                            <tr>
                                                <td class="small font-monospace">{{ $payout->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="fw-bold font-monospace">{{ number_format($payout->amount, 0, ',', ' ') }} FCFA</td>
                                                <td>
                                                    <span class="badge bg-secondary-subtle text-dark me-2">{{ strtoupper($payout->mode) }}</span>
                                                    <span class="font-monospace">{{ $payout->phone_number }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if($payout->status === 'approved')
                                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold">Succès</span>
                                                    @elseif($payout->status === 'failed')
                                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-bold" title="{{ $payout->error_message }}">Échec</span>
                                                    @else
                                                        <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-1 fw-bold">En cours</span>
                                                    @endif
                                                </td>
                                                <td class="small text-secondary font-monospace">{{ $payout->fedapay_payout_id ?? '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">Aucun retrait effectué</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('modals')
<div class="modal fade" id="editTypeModal" tabindex="-1" aria-labelledby="editTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-gradient bg-primary text-white">
                <h5 class="modal-title fw-bold" id="editTypeModalLabel"><i class="fa-solid fa-pen-to-square me-2"></i>Modifier le Type de Paiement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editTypeForm" method="POST" action="">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Libellé du Type de Paiement</label>
                        <input type="text" name="LibelleTypePaiement" id="editLibelle" class="form-control premium-input premium-input-blue-control text-uppercase" required>
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="editIsPrincipal" name="IsPrincipal" value="1" style="cursor: pointer;">
                        <label class="form-check-label fw-bold text-dark small" for="editIsPrincipal" style="cursor: pointer;">Définir comme Type Principal</label>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn premium-btn premium-btn-primary px-4 py-2"><i class="fa-solid fa-save me-2"></i>Enregistrer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endpush
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const STORAGE_KEY = 'opticlass_settings_tab';
        const tabMap = {
            year: 'year-tab',
            classes: 'classes-tab',
            fees: 'fees-tab',
            echeances: 'echeances-tab',
            evals: 'evals-tab',
            school: 'school-tab',
            payments_gateway: 'payments_gateway-tab',
        };

        function activateTab(tabKey) {
            const tabId = tabMap[tabKey];
            if (!tabId) return false;
            const tabEl = document.getElementById(tabId);
            if (!tabEl) return false;
            bootstrap.Tab.getOrCreateInstance(tabEl).show();
            localStorage.setItem(STORAGE_KEY, tabKey);
            return true;
        }

        const urlParams = new URLSearchParams(window.location.search);
        const urlTab = urlParams.get('tab');
        const openTab = @json(session('open_tab'));
        const savedTab = localStorage.getItem(STORAGE_KEY);

        if (!activateTab(urlTab) && !activateTab(openTab) && !activateTab(savedTab)) {
            const firstTab = document.querySelector('#settingsTabs .nav-link');
            if (firstTab) {
                bootstrap.Tab.getOrCreateInstance(firstTab).show();
            }
        }

        document.getElementById('settingsTabs')?.addEventListener('shown.bs.tab', function (event) {
            const tabKey = Object.entries(tabMap).find(([, id]) => event.target.id === id)?.[0];
            if (tabKey) {
                localStorage.setItem(STORAGE_KEY, tabKey);
            }
        });

        $('.edit-type-btn').on('click', function () {
            const id = $(this).data('id');
            const libelle = $(this).data('libelle');
            const isPrincipal = $(this).data('principal');

            $('#editTypeForm').attr('action', `/paiements/types-paiement/update/${id}`);
            $('#editLibelle').val(libelle);
            $('#editIsPrincipal').prop('checked', isPrincipal == 1);

            bootstrap.Modal.getOrCreateInstance(document.getElementById('editTypeModal')).show();
        });
    });
</script>
@endsection
