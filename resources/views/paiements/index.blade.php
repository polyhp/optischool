@extends('layouts.app')

@slot('title', 'Gestion des Paiements')

@section('styles')
<style>
    .form-check-input {
        accent-color: #0d6efd;
        transition: none !important;
    }
    /* Choices dropdown custom styling to prevent clipping and limit to 5 lines */
    .choices {
        overflow: visible !important;
    }
    .choices__list--dropdown {
        z-index: 9999 !important;
    }
    .choices__list--dropdown .choices__list {
        max-height: 180px !important; /* Limit dropdown to ~5 items */
        overflow-y: auto !important;
    }
    .tab-content, .tab-pane, .card-body, .card {
        overflow: visible !important;
    }
    .form-check-input[type="checkbox"], .form-check-input[type="radio"] {
        min-width: 1.15rem; min-height: 1.15rem; border-radius: 0.35rem;
    }
    .form-check-input[type="checkbox"]:checked, .form-check-input[type="radio"]:checked {
        background-color: #0d6efd !important;
        border-color: #0d6efd !important;
        transition: none !important;
    }
    .premium-payment-type-item input.form-check-input:checked {
        accent-color: #0d6efd !important;
        background-color: #0d6efd !important;
        border-color: #0d6efd !important;
        transition: none !important;
    }
    .premium-table tr, 
    .premium-table td,
    .table-info,
    .table-info td {
        transition: none !important;
    }
    .table-info,
    .table-info td {
        background-color: rgba(13, 110, 253, 0.12) !important;
    }
    .payment-step-badge {
        width: 28px; height: 28px; border-radius: 50%;
        background: #1e3a8a; color: #fff; font-weight: bold;
        display: inline-flex; align-items: center; justify-content: center; font-size: 13px;
    }
    .premium-payment-type-item {
        transition: all 0.2s ease-in-out;
    }
    .premium-payment-type-item:hover {
        background-color: #f1f5f9 !important;
        border-color: #cbd5e1 !important;
        transform: translateY(-1px);
    }
    .btn-solder {
        font-size: 11px;
        padding: 2px 10px;
    }
    /* Choices dropdown styling to display exactly 5 rows with scrollbar */
    .choices__list--dropdown .choices__list {
        max-height: 200px !important;
        overflow-y: auto !important;
    }
    .choices {
        overflow: visible !important;
    }
    .choices__list--dropdown {
        z-index: 9999 !important;
    }
    /* Prevent parent containers from cutting off the dropdown list */
    .premium-card,
    .card-body,
    .tab-content,
    .tab-pane,
    .premium-form-section-container,
    .filter-bar-premium {
        overflow: visible !important;
    }
</style>
@endsection

@section('page-title', 'Gestion des Paiements')

@section('content')

<div class="card premium-card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="paiementsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-3 fw-bold" id="nouveau-tab" data-bs-toggle="tab" data-bs-target="#nouveau-panel" type="button" role="tab">
                    <i class="fa-solid fa-file-invoice-dollar me-2"></i>Nouveau paiement
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="historique-tab" data-bs-toggle="tab" data-bs-target="#historique-panel" type="button" role="tab">
                    <i class="fa-solid fa-list-check me-2"></i>Historique
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="recettes-tab" data-bs-toggle="tab" data-bs-target="#recettes-panel" type="button" role="tab">
                    <i class="fa-solid fa-chart-line me-2"></i>Recettes
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="moratoires-tab" data-bs-toggle="tab" data-bs-target="#moratoires-panel" type="button" role="tab">
                    <i class="fa-solid fa-clock me-2"></i>Moratoires
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="impayes-link-tab" type="button" role="tab" onclick="window.location='{{ route('paiements.impayes') }}'">
                    <i class="fa-solid fa-circle-exclamation me-2 text-danger"></i>Impayés
                </button>
            </li>
        </ul>

        <div class="tab-content p-4" id="paiementsTabsContent">

            <!-- ONGLET NOUVEAU PAIEMENT -->
            <div class="tab-pane fade show active" id="nouveau-panel" role="tabpanel">
                <div class="row g-4">
                    <!-- Formulaire de paiement -->
                    <div class="col-12 col-lg-8">
                        <form id="paiementForm" action="{{ route('paiements.store') }}" method="POST" class="needs-validation" novalidate>
                            @csrf

                            <!-- Date et Mode -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 bg-light border h-100">
                                        <label class="form-label small fw-bold text-secondary"><i class="fa-regular fa-calendar me-1 text-secondary"></i> Date de Saisie (Système)</label>
                                        <input type="date" value="{{ date('Y-m-d') }}" class="form-control premium-input bg-body-secondary" readonly disabled style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 bg-light border h-100">
                                        <label class="form-label small fw-bold text-secondary"><i class="fa-regular fa-calendar me-1 text-primary"></i> Date effective du paiement <span class="text-danger">*</span></label>
                                        <input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control premium-input premium-input-blue-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 bg-light border h-100 d-flex flex-column justify-content-center gap-2">
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" id="multiPaiement" name="multiPaiement">
                                            <label class="form-check-label fw-bold text-primary" for="multiPaiement">
                                                <i class="fa-solid fa-layer-group me-1"></i>Paiement multiple
                                            </label>
                                        </div>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" id="modePaiement" name="modePaiement">
                                            <label class="form-check-label fw-bold text-success" for="modePaiement">
                                                <i class="fa-solid fa-user-check me-1"></i>Ancien (élève)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sélection de l'apprenant -->
                            <div class="premium-form-section-container mb-4">
                                <div class="form-section-title mt-0 d-flex align-items-center gap-2 mb-2">
                                    <span class="payment-step-badge">1</span>
                                    <span><i class="fa-solid fa-user-graduate me-1 text-primary"></i> Sélection de l'élève</span>
                                </div>
                                <select id="apprenant" name="apprenant" class="form-select premium-input premium-input-blue-control" required>
                                    <option value="">— Rechercher un élève par nom ou prénom —</option>
                                    @foreach($apprenantsDefault as $appr)
                                        <option value="{{ $appr->IdInscription }}">
                                            {{ $appr->apprenant->NomApprenant }} {{ $appr->apprenant->PrenomApprenant }} — {{ $appr->classe->LibelleClasse ?? '—' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Chargement & Fiche Élève (AJAX) -->
                            <div id="studentBalanceLoader" class="text-center py-4 d-none">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                                <p class="text-muted small mt-2">Récupération du solde de l'élève...</p>
                            </div>

                            <div id="studentBalanceContainer" class="d-none">
                                <!-- Fiche élève -->
                                <div class="card border-0 bg-primary-subtle text-primary-emphasis p-3 rounded-4 mb-4">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <h5 class="fw-bold mb-1" id="studentCardName">—</h5>
                                            <span class="badge bg-primary rounded-pill text-white" id="studentCardClass">—</span>
                                            <span class="badge bg-secondary rounded-pill text-white" id="studentCardStatus">—</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="small text-secondary d-block">Année Scolaire</span>
                                            <strong class="fs-6 text-dark" id="studentCardYear">{{ Auth::user()->ecole->anneeScolaireActive->LibelleAnneeScolaire ?? 'En cours' }}</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Étape 2 : Saisie du Montant -->
                                <div class="premium-form-section-container mb-4">
                                    <div class="form-section-title mt-0 d-flex align-items-center gap-2 mb-3">
                                        <span class="payment-step-badge">2</span>
                                        <span><i class="fa-solid fa-coins me-1 text-primary"></i> Montant et type de frais</span>
                                    </div>

                                    <!-- Mode Paiement Unique -->
                                    <div id="paiementUnique" class="paiement-mode">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold text-secondary">Sélectionnez le type de frais</label>
                                                <div class="d-flex flex-column gap-2" id="uniqueTypeContainer">
                                                    <!-- Rempli par JS -->
                                                </div>
                                            </div>
                                            <div class="col-md-6 d-flex flex-column justify-content-between">
                                                <div class="p-3 bg-white border rounded-4 mb-3 shadow-sm">
                                                    <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-info-circle me-1"></i>Détail du frais</h6>
                                                    <div class="d-flex justify-content-between mb-1 small">
                                                        <span class="text-secondary">Montant exigé :</span>
                                                        <span class="fw-bold font-monospace" id="detailFraisExpected">0 F</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-1 small">
                                                        <span class="text-secondary">Déjà payé :</span>
                                                        <span class="fw-bold text-success font-monospace" id="detailFraisPaid">0 F</span>
                                                    </div>
                                                    <hr class="my-2">
                                                    <div class="d-flex justify-content-between small">
                                                        <span class="fw-bold text-dark">Reste à payer :</span>
                                                        <span class="fw-bold text-danger font-monospace fs-6" id="detailFraisRemaining">0 F</span>
                                                    </div>
                                                </div>

                                                <div class="mb-2">
                                                    <label class="form-label small fw-bold text-secondary">Montant à verser <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="number" id="montant" name="montant" min="1" step="1" class="form-control premium-input premium-input-blue-control text-end fs-4 fw-bold font-monospace text-primary" placeholder="0">
                                                        <span class="input-group-text bg-white fw-bold">FCFA</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Mode Paiement Multiple -->
                                    <div id="paiementMultiple" class="paiement-mode d-none">
                                        <p class="small text-muted mb-3">Saisissez les montants pour chaque frais ou cliquez sur le bouton <span class="badge bg-warning text-dark"><i class="fa-solid fa-check-double me-1"></i>Solder</span> pour remplir automatiquement.</p>
                                        <div class="row g-3" id="multipleTypeContainer">
                                            <!-- Rempli par JS -->
                                        </div>
                                        <div class="mt-4 p-3 rounded-4 bg-light border d-flex justify-content-between align-items-center">
                                            <span class="fw-bold text-secondary"><i class="fa-solid fa-calculator me-1"></i>Total cumulé à verser :</span>
                                            <span class="fs-4 fw-bold text-primary font-monospace" id="multipleTotalDisplay">0 FCFA</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn premium-btn premium-btn-primary px-5 py-3 rounded-4">
                                        <i class="fa-solid fa-hand-holding-dollar me-2"></i>Enregistrer le paiement
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Aide rapide -->
                    <div class="col-12 col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 bg-light p-4 h-100">
                            <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-circle-question me-2"></i>Aide & Règles</h6>
                            <ul class="small text-secondary mb-0 ps-3">
                                <li class="mb-3">L'<strong>inscription</strong> doit être réglée avant la scolarité, sauf pour les élèves marqués en <strong>réadmission (Ancien)</strong>.</li>
                                <li class="mb-3">Le mode <strong>multiple</strong> vous fait gagner du temps en permettant d'encaisser l'inscription, la scolarité et les frais annexes en une seule transaction.</li>
                                <li class="mb-3">Un <strong>reçu PDF</strong> est généré immédiatement après chaque opération et peut être téléchargé à tout moment depuis l'historique.</li>
                                <li class="mb-3">Si l'adresse e-mail d'un parent est enregistrée, le reçu lui sera <strong>envoyé par e-mail automatiquement</strong>.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ONGLET HISTORIQUE -->
            <div class="tab-pane fade" id="historique-panel" role="tabpanel">
                <div class="filter-bar-premium mb-4">
                    <form method="GET" action="{{ route('paiements.index') }}" class="row g-3 align-items-end" id="historyFilterForm">
                        <input type="hidden" name="tab" value="historique">
                        <input type="hidden" name="date_sort" id="dateSortInput" value="{{ request('date_sort', 'desc') }}">
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold text-secondary">Date</label>
                            <input type="date" name="dateFiltre" class="form-control premium-input premium-input-blue-control" value="{{ request('dateFiltre') }}">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold text-secondary">Apprenant</label>
                            <select name="apprenantt" id="apprenanttFiltre" class="form-select premium-input premium-input-blue-control">
                                <option value="">Tous</option>
                                @foreach($apprenantsDefault as $appr)
                                    <option value="{{ $appr->IdInscription }}" {{ request('apprenantt') == $appr->IdInscription ? 'selected' : '' }}>
                                        {{ $appr->apprenant->NomApprenant }} {{ $appr->apprenant->PrenomApprenant }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold text-secondary">Niveau</label>
                            <select name="niveau" class="form-select premium-input premium-input-blue-control">
                                <option value="">Tous</option>
                                @foreach($niveaux as $niv)
                                    <option value="{{ $niv->IdNiveau }}" {{ request('niveau') == $niv->IdNiveau ? 'selected' : '' }}>{{ $niv->Libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold text-secondary">Type</label>
                            <select name="typePaiement" class="form-select premium-input premium-input-blue-control">
                                <option value="">Tous</option>
                                @foreach($typesPaiement as $tp)
                                    <option value="{{ $tp->IdTypePaiement }}" {{ request('typePaiement') == $tp->IdTypePaiement ? 'selected' : '' }}>{{ $tp->LibelleTypePaiement }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <a href="{{ route('paiements.index') }}?tab=historique" class="btn btn-secondary me-2">Réinitialiser</a>
                            <button type="submit" class="btn premium-btn premium-btn-primary px-4"><i class="fa-solid fa-magnifying-glass me-2"></i>Filtrer</button>
                        </div>
                    </form>
                </div>

                <form id="bulkSendForm" method="POST" action="{{ route('paiements.recu.bulk-send-email') }}">
                    @csrf
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <button type="submit" class="btn btn-primary rounded-pill btn-sm px-3 shadow-sm fw-bold" id="bulkSendBtn" disabled>
                            <i class="fa-solid fa-paper-plane me-1"></i> Envoyer les reçus en bloc (<span id="selectedCount">0</span>)
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table premium-table align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">
                                        <input type="checkbox" id="selectAllPayments" class="form-check-input">
                                    </th>
                                    <th>
                                        <a href="javascript:void(0)" onclick="toggleDateSort()" class="text-decoration-none text-dark d-flex align-items-center gap-1 fw-bold">
                                            Date Effective
                                            @if(request('date_sort') === 'asc')
                                                <i class="fa-solid fa-arrow-up-short-wide text-primary"></i>
                                            @else
                                                <i class="fa-solid fa-arrow-down-wide-short text-primary"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Saisi le</th>
                                    <th>Apprenant</th>
                                    <th>Classe</th>
                                    <th>Type</th>
                                    <th>Montant</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $sumTable = 0; @endphp
                                @forelse($paiements as $p)
                                    @php $sumTable += $p->MontantPaye; @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="payment_ids[]" value="{{ $p->IdPaiement }}" class="form-check-input payment-checkbox">
                                        </td>
                                        <td class="font-monospace text-secondary">{{ date('d/m/Y', strtotime($p->DatePaiement)) }}</td>
                                        <td class="font-monospace fw-bold text-dark">
                                            {{ $p->created_at ? $p->created_at->format('d/m/Y H:i') : date('d/m/Y', strtotime($p->DateSaisie)) . ' 00:00' }}
                                        </td>
                                        <td class="fw-bold">{{ $p->inscription->apprenant->NomApprenant }} {{ $p->inscription->apprenant->PrenomApprenant }}</td>
                                        <td><span class="badge bg-primary-subtle text-primary rounded-pill">{{ $p->inscription->classe->LibelleClasse ?? '—' }}</span></td>
                                        <td>{{ $p->typePaiement->LibelleTypePaiement }}</td>
                                        <td class="fw-bold font-monospace text-primary">{{ number_format($p->MontantPaye, 0, '.', '.') }} F</td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end align-items-center gap-2">
                                                <a href="{{ route('paiements.recu', $p->IdPaiement) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold shadow-sm" style="font-size: 11px;" title="Télécharger le reçu PDF">
                                                    <i class="fa-solid fa-file-pdf me-1"></i>Reçu
                                                </a>
                                                <button type="submit" formAction="{{ route('paiements.recu.send-email', $p->IdPaiement) }}" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-bold shadow-sm" style="font-size: 11px;" title="Envoyer le reçu par email au parent">
                                                    <i class="fa-solid fa-paper-plane me-1"></i> Envoyer Reçu
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center text-muted py-5">Aucun paiement trouvé</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>
                @if(count($paiements) > 0)
                    <div class="mt-3 p-3 bg-light rounded-4 d-flex justify-content-between">
                        <span class="fw-bold">Total affiché</span>
                        <span class="fw-bold text-success font-monospace fs-5">{{ number_format($sumTable, 0, '.', '.') }} F</span>
                    </div>
                @endif
            </div>

            <!-- ONGLET RECETTES -->
            <div class="tab-pane fade" id="recettes-panel" role="tabpanel">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card stat-card-financial financial-blue border-0">
                            <div class="financial-header-premium"><i class="fa-solid fa-calendar-day me-2"></i>Total journalier</div>
                            <div class="card-body p-4">
                                @if(count($payJour) > 0)
                                    @php $totalJ = 0; @endphp
                                    <ul class="list-group list-group-flush mb-3">
                                        @foreach($payJour as $pj)
                                            @php $totalJ += $pj->MontantTotal; @endphp
                                            <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                                                <span>{{ $pj->LibelleTypePaiement }}</span>
                                                <span class="badge bg-primary-subtle text-primary font-monospace">{{ number_format($pj->MontantTotal, 0, '.', '.') }} F</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="total-highlight-box d-flex justify-content-between">
                                        <span class="fw-bold">Somme totale</span>
                                        <span class="fw-bold text-primary fs-3 font-monospace">{{ number_format($totalJ, 0, '.', '.') }} F</span>
                                    </div>
                                @else
                                    <div class="text-center py-4 text-muted">Aucun versement aujourd'hui</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card stat-card-financial financial-emerald border-0">
                            <div class="financial-header-premium"><i class="fa-solid fa-calendar-days me-2"></i>Total mensuel</div>
                            <div class="card-body p-4">
                                @if(count($payMens) > 0)
                                    @php $totalM = 0; @endphp
                                    <ul class="list-group list-group-flush mb-3">
                                        @foreach($payMens as $pm)
                                            @php $totalM += $pm->MontantTotal; @endphp
                                            <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                                                <span>{{ $pm->LibelleTypePaiement }}</span>
                                                <span class="badge bg-success-subtle text-success font-monospace">{{ number_format($pm->MontantTotal, 0, '.', '.') }} F</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="total-highlight-box d-flex justify-content-between">
                                        <span class="fw-bold">Somme totale</span>
                                        <span class="fw-bold text-success fs-3 font-monospace">{{ number_format($totalM, 0, '.', '.') }} F</span>
                                    </div>
                                @else
                                    <div class="text-center py-4 text-muted">Aucun versement ce mois</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ONGLET MORATOIRES -->
            <div class="tab-pane fade" id="moratoires-panel" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <h6 class="fw-bold text-success mb-3"><i class="fa-solid fa-plus-circle me-2"></i>Nouveau moratoire</h6>
                        <form action="{{ route('paiements.moratoires') }}" method="POST" class="p-4 border rounded-4 bg-light">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Apprenant</label>
                                <select name="apprenant" class="form-select premium-input premium-input-blue-control" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($apprenantsDefault as $appr)
                                        <option value="{{ $appr->IdInscription }}">{{ $appr->apprenant->NomApprenant }} {{ $appr->apprenant->PrenomApprenant }} ({{ $appr->classe->LibelleClasse }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Date limite accordée</label>
                                <input type="date" name="dateLimite" class="form-control premium-input premium-input-blue-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Motif / détails</label>
                                <textarea name="detailMoratoire" class="form-control premium-input premium-input-blue-control" rows="3" required placeholder="Ex: Report de paiement suite à difficultés familiales..."></textarea>
                            </div>
                            <button type="submit" class="btn premium-btn btn-success w-100"><i class="fa-solid fa-circle-check me-2"></i>Enregistrer</button>
                        </form>
                    </div>
                    <div class="col-lg-7">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left me-2"></i>Moratoires actifs ({{ count($moratoires) }})</h6>
                            @if(count($moratoires) > 0)
                                <a href="{{ route('paiements.moratoires.pdf') }}" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm fw-bold">
                                    <i class="fa-solid fa-file-pdf me-1"></i> Télécharger PDF
                                </a>
                            @endif
                        </div>
                        <div class="table-responsive">
                            <table class="table premium-table align-middle">
                                <thead><tr><th>Apprenant</th><th>Classe</th><th>Tranche</th><th>Détails</th></tr></thead>
                                <tbody>
                                    @forelse($moratoires as $mor)
                                        <tr>
                                            <td class="fw-bold">{{ $mor->NomApprenant }} {{ $mor->PrenomApprenant }}</td>
                                            <td>{{ $mor->LibelleClasse }}</td>
                                            <td class="font-monospace text-danger">{{ date('d/m/Y', strtotime($mor->DateLimiteMoratoire)) }}</td>
                                            <td class="small text-muted">{{ $mor->DetailMoratoire }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted py-4">Aucun moratoire actif</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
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
        const STORAGE_KEY = 'opticlass_paiements_tab';
        const tabMap = { nouveau: 'nouveau-tab', historique: 'historique-tab', recettes: 'recettes-tab', moratoires: 'moratoires-tab' };

        function activateTab(tabKey) {
            const tabEl = document.getElementById(tabMap[tabKey]);
            if (tabEl) bootstrap.Tab.getOrCreateInstance(tabEl).show();
        }

        const urlTab = new URLSearchParams(window.location.search).get('tab');
        const savedTab = localStorage.getItem(STORAGE_KEY);
        if (urlTab && tabMap[urlTab]) activateTab(urlTab);
        else if (savedTab && tabMap[savedTab]) activateTab(savedTab);

        document.getElementById('paiementsTabs')?.addEventListener('shown.bs.tab', function (event) {
            const tabKey = Object.entries(tabMap).find(([, id]) => event.target.id === id)?.[0];
            if (tabKey) localStorage.setItem(STORAGE_KEY, tabKey);
        });

        // Initialize Choices select
        const studentSelect = new Choices('#apprenant', { 
            searchEnabled: true, 
            placeholder: true, 
            placeholderValue: 'Rechercher un élève...',
            searchResultLimit: 500,
            shouldSort: false,
            position: 'bottom'
        });
        new Choices('#apprenanttFiltre', { 
            searchEnabled: true, 
            placeholder: true, 
            placeholderValue: 'Tous les apprenants',
            searchResultLimit: 500,
            shouldSort: false,
            position: 'bottom'
        });

        let studentBalances = [];

        $('#apprenant').on('change', function() {
            const id = $(this).val();
            if (!id) {
                $('#studentBalanceContainer').addClass('d-none');
                $('#studentBalanceLoader').addClass('d-none');
                return;
            }

            $('#studentBalanceLoader').removeClass('d-none');
            $('#studentBalanceContainer').addClass('d-none');

            $.ajax({
                url: `/paiements/inscription/${id}/balances`,
                method: 'GET',
                success: function(response) {
                    $('#studentBalanceLoader').addClass('d-none');
                    $('#studentBalanceContainer').removeClass('d-none');

                    // Set student card details
                    $('#studentCardName').text(`${response.student.nom} ${response.student.prenom}`);
                    $('#studentCardClass').text(response.student.classe);
                    $('#studentCardStatus').text(response.student.statut === 'ancien' ? 'Réadmission (Ancien)' : 'Nouveau');

                    // Update checkboxes for modePaiement
                    if (response.student.statut === 'ancien') {
                        $('#modePaiement').prop('checked', true);
                    } else {
                        $('#modePaiement').prop('checked', false);
                    }

                    studentBalances = response.balances;

                    renderUniqueForm();
                    renderMultipleForm();
                },
                error: function(xhr) {
                    $('#studentBalanceLoader').addClass('d-none');
                    alert('Erreur lors du chargement des soldes de l\'élève. Veuillez réessayer.');
                }
            });
        });

        function renderUniqueForm() {
            const container = $('#uniqueTypeContainer');
            container.empty();

            studentBalances.forEach((bal, idx) => {
                const checked = idx === 0 ? 'checked' : '';
                const itemHtml = `
                    <label for="typePaiement_${bal.type_id}" class="premium-payment-type-item d-flex align-items-center justify-content-between p-3 rounded-4 bg-light border mb-0" style="cursor: pointer;">
                        <div class="d-flex align-items-center gap-3">
                            <input type="radio" id="typePaiement_${bal.type_id}" name="typePaiement" value="${bal.type_id}" class="form-check-input" ${checked} required>
                            <div>
                                <span class="fw-bold d-block">${bal.libelle}</span>
                                <span class="text-muted small">Reste à payer : ${bal.remaining.toLocaleString()} F</span>
                            </div>
                        </div>
                    </label>
                `;
                container.append(itemHtml);
            });

            // Set detail info based on checked radio
            updateUniqueDetail();

            // Listen to radio change
            $(document).off('change', 'input[name="typePaiement"]').on('change', 'input[name="typePaiement"]', updateUniqueDetail);
        }

        function updateUniqueDetail() {
            const selectedVal = $('input[name="typePaiement"]:checked').val();
            if (!selectedVal) return;

            const bal = studentBalances.find(b => b.type_id == selectedVal);
            if (bal) {
                $('#detailFraisExpected').text(bal.expected.toLocaleString() + ' F');
                $('#detailFraisPaid').text(bal.paid.toLocaleString() + ' F');
                $('#detailFraisRemaining').text(bal.remaining.toLocaleString() + ' F');
                
                // Do not pre-fill the input automatically (force manual input)
                $('#montant').val('');
                $('#montant').attr('max', bal.remaining);
            }
        }

        function renderMultipleForm() {
            const container = $('#multipleTypeContainer');
            container.empty();

            studentBalances.forEach(bal => {
                const isSolded = bal.remaining <= 0;
                const statusBadge = isSolded 
                    ? '<span class="badge bg-success-subtle text-success rounded-pill"><i class="fa-solid fa-check"></i> Soldé</span>' 
                    : `<span class="badge bg-danger-subtle text-danger rounded-pill">Reste : ${bal.remaining.toLocaleString()} F</span>`;

                const solderBtn = isSolded
                    ? ''
                    : `<button type="button" class="btn btn-sm btn-outline-warning btn-solder rounded-pill ms-2" data-type-id="${bal.type_id}" data-remaining="${bal.remaining}"><i class="fa-solid fa-check-double me-1"></i>Solder</button>`;

                const inputHtml = `
                    <div class="col-12 col-sm-6">
                        <div class="p-3 rounded-4 bg-light border">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label small fw-bold mb-0">${bal.libelle}</label>
                                <div class="d-flex align-items-center">
                                    ${statusBadge}
                                    ${solderBtn}
                                </div>
                            </div>
                            <div class="input-group">
                                <input type="number" id="montant_${bal.type_id}" name="montant_${bal.type_id}" min="0" max="${bal.remaining}" step="1" class="form-control premium-input premium-input-blue-control text-end font-monospace fw-bold multiple-amount-input" placeholder="0" value="0" ${isSolded ? 'disabled' : ''}>
                                <span class="input-group-text bg-white">F</span>
                            </div>
                        </div>
                    </div>
                `;
                container.append(inputHtml);
            });

            calculateMultipleTotal();

            // Listen to solder button clicks
            $(document).off('click', '.btn-solder').on('click', '.btn-solder', function() {
                const typeId = $(this).data('type-id');
                const remaining = $(this).data('remaining');
                $(`#montant_${typeId}`).val(remaining);
                calculateMultipleTotal();
            });

            // Listen to input changes
            $(document).off('input', '.multiple-amount-input').on('input', '.multiple-amount-input', calculateMultipleTotal);
        }

        function calculateMultipleTotal() {
            let total = 0;
            $('.multiple-amount-input').each(function() {
                const val = parseFloat($(this).val()) || 0;
                total += val;
            });
            $('#multipleTotalDisplay').text(total.toLocaleString() + ' FCFA');
        }

        $('#multiPaiement').on('change', function() {
            if ($(this).is(':checked')) {
                $('#paiementUnique').addClass('d-none');
                $('#paiementMultiple').removeClass('d-none');
                // Remove required attribute from unique amount and make sure it has value 0 to not interfere
                $('#montant').removeAttr('required').val(0);
                // Enable multi inputs
                $('.multiple-amount-input').prop('disabled', false);
            } else {
                $('#paiementUnique').removeClass('d-none');
                $('#paiementMultiple').addClass('d-none');
                // Make unique amount required
                $('#montant').attr('required', true);
                updateUniqueDetail();
            }
        });

        // Checkboxes bulk logic
        const selectAll = document.getElementById('selectAllPayments');
        const checkboxes = document.querySelectorAll('.payment-checkbox');
        const bulkBtn = document.getElementById('bulkSendBtn');
        const countSpan = document.getElementById('selectedCount');

        function updateBulkBtn() {
            const checkedCount = document.querySelectorAll('.payment-checkbox:checked').length;
            if (bulkBtn) bulkBtn.disabled = checkedCount === 0;
            if (countSpan) countSpan.textContent = checkedCount;

            // Highlight checked rows
            checkboxes.forEach(cb => {
                const row = cb.closest('tr');
                if (row) {
                    if (cb.checked) {
                        row.classList.add('table-info');
                    } else {
                        row.classList.remove('table-info');
                    }
                }
            });
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => {
                    cb.checked = selectAll.checked;
                });
                updateBulkBtn();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (!this.checked) {
                    if (selectAll) selectAll.checked = false;
                } else if (document.querySelectorAll('.payment-checkbox:checked').length === checkboxes.length) {
                    if (selectAll) selectAll.checked = true;
                }
                updateBulkBtn();
            });
        });
    });

    function toggleDateSort() {
        const input = document.getElementById('dateSortInput');
        if (input) {
            input.value = input.value === 'desc' ? 'asc' : 'desc';
            input.form.submit();
        }
    }
</script>
@endsection
