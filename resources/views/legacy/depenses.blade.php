@extends('layouts.app')

@section('title', 'Gestion des Dépenses')
@section('page-title', 'Gestion des Dépenses')

@section('styles')
<style>
    .form-check-input:checked {
        background-color: #334155;
        border-color: #334155;
    }
    .form-check-input:focus {
        border-color: #334155;
        box-shadow: 0 0 0 0.25rem rgba(51, 65, 85, 0.25);
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    <!-- Navigation par onglets (Tabs) -->
    <div class="card premium-card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="depensesTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active py-3 fw-bold" id="enregistrer-tab" data-bs-toggle="tab" data-bs-target="#enregistrer-panel" type="button" role="tab" aria-controls="enregistrer-panel" aria-selected="true">
                        <i class="fa-solid fa-receipt me-2"></i>Nouvelle Dépense
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold" id="historique-tab" data-bs-toggle="tab" data-bs-target="#historique-panel" type="button" role="tab" aria-controls="historique-panel" aria-selected="false">
                        <i class="fa-solid fa-clock-rotate-left me-2"></i>Historique des Dépenses
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold" id="point-caisse-tab" data-bs-toggle="tab" data-bs-target="#point-caisse-panel" type="button" role="tab" aria-controls="point-caisse-panel" aria-selected="false">
                        <i class="fa-solid fa-scale-balanced me-2"></i>Point de Caisse Journalier
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold" id="config-tab" data-bs-toggle="tab" data-bs-target="#config-panel" type="button" role="tab" aria-controls="config-panel" aria-selected="false">
                        <i class="fa-solid fa-gears me-2"></i>Configuration
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content" id="depensesTabsContent">
        <!-- Onglet 1 : Nouvelle Dépense -->
        <div class="tab-pane fade show active" id="enregistrer-panel" role="tabpanel" aria-labelledby="enregistrer-tab">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-7">
                    <div class="premium-card">
                        <div class="premium-card-header bg-gradient bg-primary text-white">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-receipt fs-5"></i>
                                <span>Nouvelle Dépense</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('depenses.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-600 text-secondary">Date de Saisie (Système)</label>
                                        <input type="date" value="{{ date('Y-m-d') }}" class="form-control premium-input bg-body-secondary" readonly disabled style="cursor: not-allowed;">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-600 text-secondary">Date de la Dépense <span class="text-danger">*</span></label>
                                        <input type="date" name="date_depense" class="form-control premium-input" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Catégorie de Dépense <span class="text-danger">*</span></label>
                                    <select name="idtypedepense" id="idtypedepense" class="form-select premium-input" required>
                                        <option value="">Choisir la catégorie</option>
                                        @foreach($typesdepense as $type)
                                            <option value="{{ $type->idtypedepense }}">{{ $type->libelletypedepense }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Bénéficiaire <span class="text-danger">*</span></label>
                                    <input type="text" name="beneficiaire" id="beneficiaire_text" class="form-control premium-input" placeholder="Ex: Ets DURAND ou Nom de l'externe" required>
                                    <select name="beneficiaire_employee" id="beneficiaire_select" class="form-select premium-input" style="display:none;">
                                        <option value="">— Choisir un employé —</option>
                                        @foreach($employes as $emp)
                                            <option value="{{ $emp->nom }} {{ $emp->prenom }}">{{ $emp->nom }} {{ $emp->prenom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Libellé de la Dépense <span class="text-danger">*</span></label>
                                    <input type="text" name="libelledepense" class="form-control premium-input" placeholder="Ex: Achat de craies" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Direction concernée <span class="text-danger">*</span></label>
                                    <select name="iddirection" class="form-select premium-input" required>
                                        <option value="">Choisir la direction</option>
                                        @foreach($directions as $direction)
                                            <option value="{{ $direction->iddirection }}">{{ $direction->libelledirection }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Montant (FCFA) <span class="text-danger">*</span></label>
                                    <input type="number" name="montant" class="form-control premium-input" placeholder="Ex: 5000" min="0" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Commentaire</label>
                                    <textarea name="commentaire" class="form-control premium-input" rows="3" placeholder="Explications ou détails de la transaction..."></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-600 text-secondary">Pièce jointe (PDF, Image...)</label>
                                    <input type="file" name="piece_jointe" class="form-control premium-input">
                                </div>

                                <button type="submit" class="btn btn-primary w-100 premium-btn premium-btn-primary py-2">
                                    <i class="fa-solid fa-save me-2"></i> Enregistrer la Dépense
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglet 2 : Historique des Dépenses -->
        <div class="tab-pane fade" id="historique-panel" role="tabpanel" aria-labelledby="historique-tab">
            <!-- Formulaire de filtrage par date -->
            <div class="card premium-card mb-4 border shadow-sm rounded-4">
                <div class="card-body p-4 bg-light">
                    <form method="GET" action="{{ route('depenses.index') }}" class="row g-3 align-items-end">
                        <input type="hidden" name="tab" value="historique">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-600 text-secondary mb-1">
                                <i class="fa-solid fa-calendar me-1 text-primary"></i> Date de début
                            </label>
                            <input type="date" name="date_debut" class="form-control premium-input" value="{{ request('date_debut') }}">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-600 text-secondary mb-1">
                                <i class="fa-solid fa-calendar me-1 text-primary"></i> Date de fin
                            </label>
                            <input type="date" name="date_fin" class="form-control premium-input" value="{{ request('date_fin') }}">
                        </div>
                        <div class="col-12 col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary premium-btn premium-btn-primary flex-grow-1">
                                <i class="fa-solid fa-filter me-2"></i> Filtrer
                            </button>
                            @if(request()->filled('date_debut') || request()->filled('date_fin'))
                                <a href="{{ route('depenses.index', ['tab' => 'historique']) }}" class="btn btn-outline-secondary premium-btn">
                                    <i class="fa-solid fa-rotate-left me-2"></i> Effacer
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table de liste des dépenses -->
            <div class="premium-card">
                <div class="premium-card-header bg-gradient bg-primary text-white">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-list-check fs-5"></i>
                        <span>Liste des Dépenses</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table premium-table align-middle">
                            <thead>
                                <tr>
                                    <th>Date Effective</th>
                                    <th>Date Saisie</th>
                                    <th>Libellé</th>
                                    <th>Bénéficiaire</th>
                                    <th>Direction</th>
                                    <th>Catégorie</th>
                                    <th>Commentaire</th>
                                    <th>Pièce Jointe</th>
                                    <th class="text-end">Montant (FCFA)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($depenses as $dep)
                                    <tr>
                                        <td class="fw-semibold text-secondary">
                                            {{ $dep->date_depense ? \Carbon\Carbon::parse($dep->date_depense)->format('d/m/Y') : '—' }}
                                        </td>
                                        <td class="text-secondary small font-monospace">
                                            {{ $dep->date_saisie ? \Carbon\Carbon::parse($dep->date_saisie)->format('d/m/Y') : '—' }}
                                        </td>
                                        <td class="fw-bold text-dark">{{ $dep->libelledepense }}</td>
                                        <td class="fw-medium text-secondary">{{ $dep->beneficiaire ?? '—' }}</td>
                                        <td>
                                            <span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill">
                                                {{ $dep->direction->libelledirection ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-success border border-success px-3 py-2 rounded-pill">
                                                {{ $dep->typeDepense->libelletypedepense ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="small text-muted text-wrap" style="max-width: 180px;">
                                            {{ $dep->commentaire ?? '—' }}
                                        </td>
                                        <td>
                                            @if($dep->piece_jointe)
                                                <a href="{{ asset($dep->piece_jointe) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 fw-bold shadow-sm" style="font-size: 11px;">
                                                    <i class="fa-solid fa-paperclip me-1"></i>Voir
                                                </a>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-danger">
                                            {{ number_format($dep->montant, 0, ',', ' ') }} F
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-receipt d-block fs-3 mb-2 opacity-50"></i>
                                            Aucune dépense enregistrée.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglet 3 : Point de Caisse Journalier -->
        <div class="tab-pane fade" id="point-caisse-panel" role="tabpanel" aria-labelledby="point-caisse-tab">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9">
                    <!-- Date Selector Card -->
                    <div class="card premium-card mb-4 border shadow-sm rounded-4">
                        <div class="card-body p-4 bg-light">
                            <form method="GET" action="{{ route('depenses.index') }}" class="row g-3 align-items-end justify-content-center">
                                <input type="hidden" name="tab" value="point-caisse">
                                <div class="col-12 col-md-6 text-center">
                                    <label class="form-label fw-600 text-secondary mb-2">
                                        <i class="fa-solid fa-calendar me-1 text-primary"></i> Choisir la date du point
                                    </label>
                                    <input type="date" name="point_date" class="form-control premium-input text-center" value="{{ $selectedDate }}" onchange="this.form.submit()">
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Cash Flow Summary Card -->
                    <div class="card premium-card border-0 shadow-sm overflow-hidden">
                        <div class="premium-card-header bg-gradient bg-primary text-white py-3 px-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="m-0 fw-bold"><i class="fa-solid fa-scale-balanced me-2"></i>Point de Caisse du {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}</h5>
                                <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill shadow-sm">
                                    Journalier
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-4 bg-white">
                            <div class="row g-4 mb-4">
                                <!-- Fond de Caisse (Yesterday closing) -->
                                <div class="col-12 col-md-4">
                                    <div class="p-3 rounded-4 border bg-light text-center h-100 shadow-sm d-flex flex-column justify-content-center">
                                        <span class="text-secondary small fw-bold uppercase"><i class="fa-solid fa-wallet me-1 text-secondary"></i> Fond de caisse (Veille)</span>
                                        <h3 class="fw-bold font-monospace text-dark mt-2 mb-0">
                                            {{ number_format($fondDeCaisse, 0, ',', ' ') }} F
                                        </h3>
                                    </div>
                                </div>
                                <!-- Receipts (Today) -->
                                <div class="col-12 col-md-4">
                                    <div class="p-3 rounded-4 border bg-light text-center h-100 shadow-sm d-flex flex-column justify-content-center">
                                        <span class="text-secondary small fw-bold uppercase"><i class="fa-solid fa-arrow-down-long me-1 text-success"></i> Total Recettes</span>
                                        <h3 class="fw-bold font-monospace text-success mt-2 mb-0">
                                            + {{ number_format($recettesToday, 0, ',', ' ') }} F
                                        </h3>
                                    </div>
                                </div>
                                <!-- Expenses (Today) -->
                                <div class="col-12 col-md-4">
                                    <div class="p-3 rounded-4 border bg-light text-center h-100 shadow-sm d-flex flex-column justify-content-center">
                                        <span class="text-secondary small fw-bold uppercase"><i class="fa-solid fa-arrow-up-long me-1 text-danger"></i> Total Dépenses</span>
                                        <h3 class="fw-bold font-monospace text-danger mt-2 mb-0">
                                            - {{ number_format($depensesToday, 0, ',', ' ') }} F
                                        </h3>
                                    </div>
                                </div>
                            </div>

                            <!-- Final Cash Point Formula / Summary -->
                            <div class="p-4 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-25 d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <h5 class="fw-bold text-primary mb-1">Point de Caisse (Solde Final)</h5>
                                    <p class="text-secondary small mb-0 font-monospace">
                                        Formule : Recettes ({{ number_format($recettesToday, 0, ',', ' ') }} F) 
                                        + Fond de caisse ({{ number_format($fondDeCaisse, 0, ',', ' ') }} F) 
                                        - Dépenses ({{ number_format($depensesToday, 0, ',', ' ') }} F)
                                    </p>
                                </div>
                                <div class="text-end">
                                    <h2 class="fw-bold text-primary font-monospace m-0">
                                        {{ number_format($pointDeCaisse, 0, ',', ' ') }} FCFA
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglet 4 : Configuration -->
        <div class="tab-pane fade" id="config-panel" role="tabpanel" aria-labelledby="config-tab">
            <div class="row g-4">
                <!-- Ajouter une Catégorie -->
                <div class="col-12 col-lg-6">
                    <div class="premium-card h-100">
                        <div class="premium-card-header bg-gradient bg-success text-white">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-tags fs-5"></i>
                                <span>Ajouter une Catégorie de Dépense</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('depenses.store-type') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Nouveau Type / Catégorie de Dépense</label>
                                    <div class="input-group">
                                        <input type="text" name="libelletypedepense" class="form-control premium-input" placeholder="Ex: Fourniture" required>
                                        <button type="submit" class="btn btn-success premium-btn text-white">Ajouter</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Ajouter une Direction -->
                <div class="col-12 col-lg-6">
                    <div class="premium-card h-100">
                        <div class="premium-card-header bg-gradient bg-success text-white">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-sitemap fs-5"></i>
                                <span>Ajouter une Direction</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('depenses.store-direction') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Nouvelle Direction</label>
                                    <div class="input-group">
                                        <input type="text" name="libelledirection" class="form-control premium-input" placeholder="Ex: Comptabilité" required>
                                        <button type="submit" class="btn btn-success premium-btn text-white">Ajouter</button>
                                    </div>
                                </div>
                            </form>
                        </div>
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
        // Tab persistence via localStorage or request parameter
        const urlParams = new URLSearchParams(window.location.search);
        let activeTab = urlParams.get('tab') ? '#' + urlParams.get('tab') + '-panel' : (localStorage.getItem('activeExpensesTab') || '#enregistrer-panel');
        
        const tabTriggerEl = document.querySelector(`button[data-bs-target="${activeTab}"]`);
        if (tabTriggerEl) {
            const tab = bootstrap.Tab.getOrCreateInstance(tabTriggerEl);
            tab.show();
        }

        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            const target = $(e.target).attr('data-bs-target');
            localStorage.setItem('activeExpensesTab', target);
        });

        // Dynamic Beneficiary Selection logic
        const typeSelect = $('#idtypedepense');
        const benefText = $('#beneficiaire_text');
        const benefSelect = $('#beneficiaire_select');

        function toggleBeneficiaryField() {
            const selectedText = typeSelect.find('option:selected').text().trim().toUpperCase();
            if (selectedText === 'SALAIRES ET PRIMES') {
                benefText.hide().removeAttr('required').attr('name', 'beneficiaire_text_temp');
                benefSelect.show().attr('required', true).attr('name', 'beneficiaire');
            } else {
                benefSelect.hide().removeAttr('required').attr('name', 'beneficiaire_select_temp');
                benefText.show().attr('required', true).attr('name', 'beneficiaire');
            }
        }

        typeSelect.on('change', toggleBeneficiaryField);
        toggleBeneficiaryField(); // Run on page load
    });
</script>
@endsection
