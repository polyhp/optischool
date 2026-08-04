@extends('layouts.app')

@slot('title', 'Gestion des Apprenants')

@section('page-title', 'Gestion des Apprenants')



@section('content')

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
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
        <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="apprenantsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-3 fw-bold" id="inscription-tab" data-bs-toggle="tab" data-bs-target="#inscription-panel" type="button" role="tab">
                    <i class="fa-solid fa-user-plus me-2"></i>Nouvelle inscription
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="liste-tab" data-bs-toggle="tab" data-bs-target="#liste-panel" type="button" role="tab">
                    <i class="fa-solid fa-users me-2"></i>Liste des apprenants
                </button>
            </li>
        </ul>
        <div class="tab-content p-4" id="apprenantsTabsContent">
            <div class="tab-pane fade show active" id="inscription-panel" role="tabpanel">
<div class="row g-4 mb-0 justify-content-between">
    <!-- Form Card -->
    <div class="col-12 col-lg-7">
        <div class="card premium-card border-0">
            <div class="card-header premium-form-header py-3 px-4 border-0 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="premium-header-icon-wrapper">
                        <i class="fa-solid fa-user-plus text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-white">Nouvel Apprenant</h5>
                        <small class="text-white-50" style="font-size: 12px;">Enregistrer un nouvel élève pour l'année scolaire en cours</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('apprenants.store') }}" method="POST">
                    @csrf
                    
                    <!-- Section 1: Informations Personnelles (with blue border wrapper) -->
                    <div class="premium-form-section-container">
                        <div class="form-section-title mt-0">
                            <i class="fa-solid fa-circle-user me-2 text-primary"></i>Informations Personnelles
                        </div>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Nom</label>
                                <div class="input-with-icon">
                                    <input type="text" class="form-control premium-input premium-input-blue-control text-uppercase" name="nomApprenant" value="{{ old('nomApprenant') }}" placeholder="Ex: ANAGO" required>
                                    <i class="fa-solid fa-user"></i>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Prénom</label>
                                <div class="input-with-icon">
                                    <input type="text" class="form-control premium-input premium-input-blue-control text-uppercase" name="prenomApprenant" value="{{ old('prenomApprenant') }}" placeholder="Ex: JEAN" required>
                                    <i class="fa-solid fa-user"></i>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-0">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Date de Naissance</label>
                                <div class="input-with-icon">
                                    <input type="date" class="form-control premium-input premium-input-blue-control" name="dateNaisApprenant" value="{{ old('dateNaisApprenant') }}" max="{{ date('Y-m-d', strtotime('-3 years')) }}">
                                    <i class="fa-regular fa-calendar"></i>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold text-secondary d-block small mb-2">Sexe</label>
                                <div class="d-flex gap-2">
                                    <label class="gender-card-selector gender-card-selector-blue" for="sexeM" style="width: auto;">
                                        <input type="radio" name="sexeApprenant" id="sexeM" value="M" {{ old('sexeApprenant', 'M') == 'M' ? 'checked' : '' }} required>
                                        <div class="gender-card-content px-3 py-1" style="height: 38px; border-radius: 8px; font-size: 13px;">
                                            <i class="fa-solid fa-mars text-primary fs-6"></i>
                                            <span>M</span>
                                        </div>
                                    </label>
                                    <label class="gender-card-selector gender-card-selector-blue" for="sexeF" style="width: auto;">
                                        <input type="radio" name="sexeApprenant" id="sexeF" value="F" {{ old('sexeApprenant') == 'F' ? 'checked' : '' }}>
                                        <div class="gender-card-content px-3 py-1" style="height: 38px; border-radius: 8px; font-size: 13px;">
                                            <i class="fa-solid fa-venus text-danger fs-6"></i>
                                            <span>F</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Section 2: Classe & Liens (with blue border wrapper) -->
                    <div class="premium-form-section-container">
                        <div class="form-section-title mt-0">
                            <i class="fa-solid fa-graduation-cap me-2 text-primary"></i>Classe & Liens Parentaux
                        </div>

                        <div class="row g-3 mb-0">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Classe d'inscription</label>
                                <div class="input-with-icon">
                                    <select name="classeApprenant" class="form-select premium-input premium-input-blue-control" required>
                                        <option value="">Choisir la classe...</option>
                                        @foreach($classes as $cl)
                                            <option value="{{ $cl->IdClasse }}" {{ old('classeApprenant') == $cl->IdClasse ? 'selected' : '' }}>{{ $cl->LibelleClasse }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fa-solid fa-school"></i>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Lier un parent directement</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="flex-grow-1 input-with-icon">
                                        <select name="parent_id" id="selectParentDirect" class="form-select premium-input premium-input-blue-control">
                                            <option value="">Sélectionner un parent...</option>
                                            @foreach($parentsList as $parent)
                                                <option value="{{ $parent->IdParent }}" {{ old('parent_id') == $parent->IdParent ? 'selected' : '' }}>
                                                    {{ $parent->NomParent }} {{ $parent->PrenomParent }} - {{ $parent->TelephoneParent }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <div>
                                        <button class="btn btn-outline-primary d-flex align-items-center justify-content-center premium-input-blue-control" 
                                                style="height: 46px; width: 46px; padding: 0; border-radius: 12px; transition: all 0.25s ease;" 
                                                type="button" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalAddParentQuick" 
                                                title="Ajouter un nouveau parent">
                                            <i class="fa-solid fa-plus text-primary fs-5"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn premium-btn premium-btn-primary px-4 py-2" style="border-radius: 12px;"><i class="fa-solid fa-save me-2"></i>Enregistrer l'Apprenant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Stats Cards Side -->
    <div class="col-12 col-lg-3 d-flex flex-column gap-3">
        <!-- Compact Apprenants Stat Card -->
        <div class="card stat-card-premium-compact stat-card-blue border-0">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h6 class="text-uppercase tracking-wider fw-bold text-slate-500 mb-1" style="font-size: 11px; letter-spacing: 1px;">Apprenants</h6>
                    <div class="fs-3 fw-extrabold text-slate-800 mb-0 font-monospace">{{ $apprenantsCount }}</div>
                </div>
                <div class="stat-icon-wrapper bg-blue-subtle text-blue" style="width: 40px; height: 40px; border-radius: 10px;">
                    <i class="fa-solid fa-user-graduate fs-5"></i>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1 text-slate-500" style="font-size: 11px;">
                <i class="fa-solid fa-circle-check text-success"></i>
                <span>Total inscrits</span>
            </div>
        </div>
        
        <!-- Compact Inscriptions Stat Card -->
        <div class="card stat-card-premium-compact stat-card-emerald border-0">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h6 class="text-uppercase tracking-wider fw-bold text-slate-500 mb-1" style="font-size: 11px; letter-spacing: 1px;">Inscriptions</h6>
                    <div class="fs-3 fw-extrabold text-slate-800 mb-0 font-monospace">{{ $inscriptionsCount }}</div>
                </div>
                <div class="stat-icon-wrapper bg-emerald-subtle text-emerald" style="width: 40px; height: 40px; border-radius: 10px;">
                    <i class="fa-solid fa-school-flag fs-5"></i>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1 text-slate-500" style="font-size: 11px;">
                <i class="fa-solid fa-circle-check text-success"></i>
                <span>Cette année</span>
            </div>
        </div>
    </div>
</div>
            </div>

            <div class="tab-pane fade" id="liste-panel" role="tabpanel">
<!-- List Card -->
<div class="card premium-card border-0">
    <div class="premium-card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <div class="premium-header-icon-wrapper" style="background: rgba(255, 255, 255, 0.15);">
                <i class="fa-solid fa-users text-white"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-white">Liste des Apprenants</h5>
                <small class="text-white-50" style="font-size: 12px;">Affichage des 5 élèves les plus en retard de payement ou selon filtres</small>
            </div>
        </div>
        
        <button class="btn btn-sm btn-light text-danger fw-bold rounded-pill px-3 py-2 border-0 shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalAbandonGlobal">
            <i class="fa-solid fa-circle-exclamation text-danger"></i>Signaler Abandon
        </button>
    </div>
    
    <div class="card-body p-4">
        <!-- Filters form -->
        <form method="GET" action="{{ route('apprenants.index') }}" class="row g-3 mb-4 p-3 filter-bar-premium align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-secondary">Niveau</label>
                <div class="input-with-icon">
                    <select name="niveau" class="form-select premium-input" onchange="this.form.submit()">
                        <option value="">Tous les niveaux</option>
                        @foreach($niveaux as $niv)
                            <option value="{{ $niv->IdNiveau }}" {{ request('niveau') == $niv->IdNiveau ? 'selected' : '' }}>{{ $niv->Code }} - {{ $niv->Libelle }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>
            
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-secondary">Classe</label>
                <div class="input-with-icon">
                    <select name="classe" class="form-select premium-input" onchange="this.form.submit()">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $cl)
                            <option value="{{ $cl->IdClasse }}" {{ request('classe') == $cl->IdClasse ? 'selected' : '' }}>{{ $cl->LibelleClasse }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-school"></i>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold text-secondary">Recherche</label>
                <div class="input-group" style="height: 46px;">
                    <span class="input-group-text bg-white border-end-0 text-slate-400" style="border-radius: 12px 0 0 12px; border: 1px solid #cbd5e1;"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="searchApprenant" name="search" class="form-control border-start-0 premium-input" style="border-radius: 0 12px 12px 0;" placeholder="Rechercher par nom ou prénom..." value="{{ request('search') }}">
                    <button class="btn btn-primary premium-btn-primary px-3" type="submit" style="border-radius: 12px; margin-left: 8px;"><i class="fa-solid fa-magnifying-glass me-1"></i>Filtrer</button>
                </div>
            </div>

            <div class="col-12 col-md-2">
                <a href="{{ route('apprenants.index') }}" class="btn btn-outline-secondary w-100 rounded-3 py-2 d-flex align-items-center justify-content-center gap-2" style="height: 46px; border-radius: 12px !important;"><i class="fa-solid fa-rotate-right"></i>Réinitialiser</a>
            </div>
        </form>

        <!-- Table list -->
        <div class="table-responsive">
            <table class="table premium-table align-middle">
                <thead>
                    <tr>
                        <th>Apprenant</th>
                        <th>Classe</th>
                        <th>Parent lié</th>
                        <th>Statut</th>
                        <th class="text-center text-warning fw-bold"><i class="fa-solid fa-clock-rotate-left me-1"></i>Reste Tranche</th>
                        <th class="text-center text-danger fw-bold"><i class="fa-solid fa-hand-holding-dollar me-1"></i>Reste Total</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inscriptions as $insc)
                        @php
                            $appr = $insc->apprenant;
                            $statusClass = 'status-badge-active';
                            if ($insc->Etat === 'abandon') $statusClass = 'status-badge-abandon';
                            if ($insc->Etat === 'transfert') $statusClass = 'status-badge-transfert';
                        @endphp
                        <tr class="{{ $insc->Etat === 'abandon' ? 'table-danger-subtle' : '' }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-initials-wrapper bg-gradient-avatar-{{ strtolower($appr->SexeApprenant) }} text-white fw-bold">
                                        {{ substr($appr->NomApprenant, 0, 1) }}{{ substr($appr->PrenomApprenant, 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="fw-bold d-block text-dark text-uppercase" style="font-size: 15px; letter-spacing: 0.2px;">{{ $appr->NomApprenant }}</span>
                                        <span class="text-slate-500 fw-semibold" style="font-size: 13px;">{{ $appr->PrenomApprenant }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 font-monospace" style="font-weight: 700;">{{ $insc->classe->LibelleClasse }}</span>
                            </td>
                            <td>
                                @php
                                    $linkedParent = $appr->parent->first();
                                @endphp
                                @if($linkedParent)
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold text-slate-700 d-flex align-items-center gap-1">
                                            <i class="fa-solid fa-user-tie text-slate-400" style="font-size: 12px;"></i>
                                            {{ $linkedParent->NomParent }} {{ $linkedParent->PrenomParent }}
                                        </span>
                                        <span class="small font-monospace text-slate-500 mt-1 d-inline-flex align-items-center gap-1" style="font-size: 11px;">
                                            <i class="fa-solid fa-phone text-muted" style="font-size: 10px;"></i>
                                            {{ $linkedParent->TelephoneParent }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-muted small italic d-inline-flex align-items-center gap-1">
                                        <i class="fa-solid fa-link-slash"></i> Aucun parent
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    <span class="status-dot"></span>
                                    {{ $insc->Etat }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $insc->reste_tranche > 0 ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-success-subtle text-success-emphasis border border-success-subtle' }} px-3 py-2 rounded-3 font-monospace" style="font-size: 13px; font-weight: 700;">
                                    {{ number_format($insc->reste_tranche, 0, ',', ' ') }} F
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $insc->reste_total > 0 ? 'bg-danger-subtle text-danger-emphasis border border-danger-subtle' : 'bg-success-subtle text-success-emphasis border border-success-subtle' }} px-3 py-2 rounded-3 font-monospace" style="font-size: 13px; font-weight: 700;">
                                    {{ number_format($insc->reste_total, 0, ',', ' ') }} F
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <!-- View details -->
                                    <button class="btn btn-action-premium btn-action-view" data-bs-toggle="modal" data-bs-target="#modalSee-{{ $appr->IdApprenant }}" title="Détails de l'apprenant">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                    <!-- Edit Profile -->
                                    <button class="btn btn-action-premium btn-action-edit" data-bs-toggle="modal" data-bs-target="#modalEdit-{{ $appr->IdApprenant }}" title="Modifier le profil">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <!-- Manage Status -->
                                    <button class="btn btn-action-premium btn-action-status" data-bs-toggle="modal" data-bs-target="#modalStatus-{{ $appr->IdApprenant }}" title="Changer le statut / Inscription">
                                        <i class="fa-solid fa-circle-info"></i>
                                    </button>

                                    <!-- Link Parent -->
                                    <button class="btn btn-action-premium btn-action-link" data-bs-toggle="modal" data-bs-target="#modalLink-{{ $appr->IdApprenant }}" title="Lier un parent">
                                        <i class="fa-solid fa-link"></i>
                                    </button>

                                    <!-- Send Email Reminder -->
                                    <button class="btn btn-action-premium btn-action-mail btn-send-late-email" 
                                            data-student-id="{{ $appr->IdApprenant }}" 
                                            data-student-name="{{ $appr->NomApprenant }} {{ $appr->PrenomApprenant }}"
                                            data-has-delay="{{ ($insc->reste_tranche > 0 || $insc->reste_total > 0) ? 'true' : 'false' }}"
                                            title="Envoyer un rappel de retard de paiement">
                                        <i class="fa-solid fa-envelope"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        @push('modals')
                        <!-- Modal See Details -->
                        <div class="modal fade" id="modalSee-{{ $appr->IdApprenant }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-premium border-0">
                                    <div class="modal-header modal-header-premium bg-gradient-blue">
                                        <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-circle-user me-2"></i>Détails de l'Apprenant</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="text-center mb-4">
                                            <div class="avatar-initials-wrapper bg-gradient-avatar-{{ strtolower($appr->SexeApprenant) }} text-white fw-bold mx-auto mb-2" style="width: 70px; height: 70px; font-size: 24px; border-radius: 20px;">
                                                {{ substr($appr->NomApprenant, 0, 1) }}{{ substr($appr->PrenomApprenant, 0, 1) }}
                                            </div>
                                            <h4 class="fw-bold text-slate-800 mb-0 text-uppercase">{{ $appr->NomApprenant }} {{ $appr->PrenomApprenant }}</h4>
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 font-monospace mt-2" style="font-weight: 700;">{{ $insc->classe->LibelleClasse }}</span>
                                        </div>

                                        <div class="row g-3 mb-4">
                                            <div class="col-6">
                                                <div class="p-3 bg-light rounded-4 text-center">
                                                    <small class="text-slate-500 d-block fw-semibold mb-1" style="font-size: 11px;">Sexe</small>
                                                    <span class="fw-bold text-slate-800 fs-6">
                                                        <i class="fa-solid {{ $appr->SexeApprenant == 'M' ? 'fa-mars text-primary' : 'fa-venus text-danger' }} me-1"></i>
                                                        {{ $appr->SexeApprenant == 'M' ? 'Masculin' : 'Féminin' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="p-3 bg-light rounded-4 text-center">
                                                    <small class="text-slate-500 d-block fw-semibold mb-1" style="font-size: 11px;">Date de Naissance</small>
                                                    <span class="fw-bold text-slate-800 fs-6">
                                                        <i class="fa-regular fa-calendar text-muted me-1"></i>
                                                        {{ $appr->DateNaisApprenant ? date('d/m/Y', strtotime($appr->DateNaisApprenant)) : 'Non définie' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="fw-bold text-slate-800 mb-3"><i class="fa-solid fa-users me-2 text-primary"></i>Parent(s) lié(s)</h6>
                                        @php
                                            $linkedParents = DB::table('parents')
                                                ->join('famille', 'parents.IdParent', '=', 'famille.IdParent')
                                                ->where('famille.IdApprenant', $appr->IdApprenant)
                                                ->select('famille.id as family_row_id', 'parents.NomParent', 'parents.PrenomParent', 'parents.TelephoneParent')
                                                ->get();
                                        @endphp
                                        @forelse($linkedParents as $lp)
                                            <div class="d-flex justify-content-between align-items-center p-3 rounded-4 mb-2 border border-light-subtle shadow-sm bg-white">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                                        <i class="fa-solid fa-user-tie text-secondary fs-5"></i>
                                                    </div>
                                                    <div>
                                                        <span class="fw-bold d-block text-slate-800 text-uppercase" style="font-size: 14px;">{{ $lp->NomParent }} {{ $lp->PrenomParent }}</span>
                                                        <small class="text-slate-500 font-monospace d-flex align-items-center gap-1" style="font-size: 12px;">
                                                            <i class="fa-solid fa-phone" style="font-size: 10px;"></i>{{ $lp->TelephoneParent }}
                                                        </small>
                                                    </div>
                                                </div>
                                                <form action="{{ route('apprenants.unlink-parent', $lp->family_row_id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment délier ce parent?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle" style="width: 32px; height: 32px; padding:0;" title="Délier ce parent">
                                                        <i class="fa-solid fa-unlink"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @empty
                                            <div class="alert alert-light border text-center py-4 rounded-4 text-muted">
                                                <i class="fa-solid fa-link-slash fs-3 d-block mb-2 text-slate-400 opacity-50"></i>
                                                <span style="font-size: 13px;">Aucun parent n'est lié pour le moment.</span>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Edit Profile -->
                        <div class="modal fade" id="modalEdit-{{ $appr->IdApprenant }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-premium border-0">
                                    <div class="modal-header modal-header-premium bg-gradient-green">
                                        <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-user-pen me-2"></i>Modifier l'Apprenant</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <form action="{{ route('apprenants.update', $appr->IdApprenant) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold text-secondary small">Nom</label>
                                                <div class="input-with-icon">
                                                    <input type="text" class="form-control premium-input text-uppercase" name="nomApprenant" value="{{ $appr->NomApprenant }}" required>
                                                    <i class="fa-solid fa-user"></i>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold text-secondary small">Prénom</label>
                                                <div class="input-with-icon">
                                                    <input type="text" class="form-control premium-input text-uppercase" name="prenomApprenant" value="{{ $appr->PrenomApprenant }}" required>
                                                    <i class="fa-solid fa-user"></i>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                 <label class="form-label fw-semibold text-secondary small">Classe d'inscription (non modifiable)</label>
                                                 <div class="input-with-icon">
                                                     <input type="text" class="form-control premium-input bg-light" value="{{ $insc->classe->LibelleClasse }}" readonly disabled>
                                                     <i class="fa-solid fa-school"></i>
                                                 </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold text-secondary d-block small mb-2">Sexe</label>
                                                <div class="d-flex gap-2">
                                                    <label class="gender-card-selector" for="editSexeM-{{ $appr->IdApprenant }}" style="width: auto;">
                                                        <input type="radio" name="sexeApprenant" id="editSexeM-{{ $appr->IdApprenant }}" value="M" {{ $appr->SexeApprenant == 'M' ? 'checked' : '' }} required>
                                                        <div class="gender-card-content px-3 py-1" style="height: 38px; border-radius: 8px; font-size: 13px;">
                                                            <i class="fa-solid fa-mars text-primary fs-6"></i>
                                                            <span>M</span>
                                                        </div>
                                                    </label>
                                                    <label class="gender-card-selector" for="editSexeF-{{ $appr->IdApprenant }}" style="width: auto;">
                                                        <input type="radio" name="sexeApprenant" id="editSexeF-{{ $appr->IdApprenant }}" value="F" {{ $appr->SexeApprenant == 'F' ? 'checked' : '' }}>
                                                        <div class="gender-card-content px-3 py-1" style="height: 38px; border-radius: 8px; font-size: 13px;">
                                                            <i class="fa-solid fa-venus text-danger fs-6"></i>
                                                            <span>F</span>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label fw-semibold text-secondary small">Date de Naissance</label>
                                                <div class="input-with-icon">
                                                    <input type="date" class="form-control premium-input" name="dateNaisApprenant" value="{{ $appr->DateNaisApprenant }}" max="{{ date('Y-m-d', strtotime('-3 years')) }}">
                                                    <i class="fa-regular fa-calendar"></i>
                                                </div>
                                            </div>

                                            <div class="text-end">
                                                <button type="submit" class="btn btn-success premium-btn px-4" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); border:none;"><i class="fa-solid fa-check me-2"></i>Sauvegarder</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Manage Status -->
                        <div class="modal fade" id="modalStatus-{{ $appr->IdApprenant }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-premium border-0">
                                    <div class="modal-header modal-header-premium bg-gradient-orange text-white">
                                        <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-circle-question me-2"></i>Statut de l'inscription</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4 text-center">
                                        <div class="avatar-initials-wrapper bg-gradient-avatar-{{ strtolower($appr->SexeApprenant) }} text-white fw-bold mx-auto mb-2" style="width: 60px; height: 60px; font-size: 20px; border-radius: 16px;">
                                            {{ substr($appr->NomApprenant, 0, 1) }}{{ substr($appr->PrenomApprenant, 0, 1) }}
                                        </div>
                                        <h5 class="fw-bold mb-4 text-slate-800 text-uppercase">{{ $appr->NomApprenant }} {{ $appr->PrenomApprenant }}</h5>
                                        
                                        <form action="{{ route('apprenants.status', $appr->IdApprenant) }}" method="POST">
                                            @csrf
                                            <div class="d-flex flex-column gap-3">
                                                @if($insc->Etat !== 'actif')
                                                    <button type="submit" name="status" value="actif" class="btn btn-premium-action-option btn-active py-3 rounded-4 fw-bold">
                                                        <i class="fa-solid fa-circle-check me-2"></i>Activer l'apprenant (Actif)
                                                    </button>
                                                @endif
                                                
                                                @if($insc->Etat !== 'abandon')
                                                    <button type="button" class="btn btn-premium-action-option btn-abandon py-3 rounded-4 fw-bold" onclick="showAbandonDateForm({{ $appr->IdApprenant }})">
                                                        <i class="fa-solid fa-ban me-2"></i>Signaler Abandon
                                                    </button>
                                                    <div id="abandonDateDiv-{{ $appr->IdApprenant }}" class="d-none mt-2 p-3 bg-light rounded-4 text-start">
                                                        <label class="form-label small fw-bold text-secondary">Date d'abandon</label>
                                                        <div class="input-with-icon mb-3">
                                                            <input type="date" name="date_abandon" value="{{ date('Y-m-d') }}" class="form-control premium-input">
                                                            <i class="fa-regular fa-calendar"></i>
                                                        </div>
                                                        <button type="submit" name="status" value="abandon" class="btn btn-danger w-100 py-2 rounded-3 fw-bold">Valider l'abandon</button>
                                                    </div>
                                                @endif

                                                @if($insc->Etat !== 'transfert')
                                                    <button type="submit" name="status" value="transfert" class="btn btn-premium-action-option btn-transfer py-3 rounded-4 fw-bold">
                                                        <i class="fa-solid fa-arrow-right-arrow-left me-2"></i>Signaler Transfert
                                                    </button>
                                                @endif
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Link Parent -->
                        <div class="modal fade" id="modalLink-{{ $appr->IdApprenant }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content modal-premium border-0">
                                    <div class="modal-header modal-header-premium bg-gradient-cyan">
                                        <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-link me-2 text-white"></i>Lier un Parent existant</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <form action="{{ route('apprenants.link-parent', $appr->IdApprenant) }}" method="POST">
                                            @csrf
                                            <div class="mb-4">
                                                <label class="form-label fw-semibold text-secondary small">Choisir le parent</label>
                                                <div class="input-with-icon">
                                                    <select name="parent_id" class="form-select premium-input" required>
                                                        <option value="">Sélectionner un parent dans la liste...</option>
                                                        @foreach($parentsList as $parent)
                                                            <option value="{{ $parent->IdParent }}">
                                                                {{ $parent->NomParent }} {{ $parent->PrenomParent }} - {{ $parent->TelephoneParent }} ({{ $parent->ProfessionParent ?: 'Sans profession' }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <i class="fa-solid fa-user-tie"></i>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <button type="submit" class="btn btn-info text-white premium-btn px-4" style="background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%); border:none;"><i class="fa-solid fa-link me-2"></i>Lier ce parent</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @endpush
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-users-slash fs-2 d-block mb-2 text-slate-400 opacity-50"></i>
                                Aucun apprenant ne correspond aux critères.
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
</div>

@push('modals')
<!-- Modal Global Abandon -->
<div class="modal fade" id="modalAbandonGlobal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-premium border-0">
            <div class="modal-header modal-header-premium bg-gradient-green text-white border-0 py-3">
                <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-circle-exclamation me-2"></i>Signaler un abandon</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formGlobalAbandon" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Choisir l'apprenant</label>
                        <div class="input-with-icon">
                            <select id="selectApprenantAbandon" class="form-select premium-input" required>
                                <option value="">Sélectionner un élève...</option>
                                @foreach($allInscriptions as $allInsc)
                                    @if($allInsc->Etat !== 'abandon')
                                        <option value="{{ $allInsc->apprenant->IdApprenant }}">
                                            {{ $allInsc->apprenant->NomApprenant }} {{ $allInsc->apprenant->PrenomApprenant }} ({{ $allInsc->classe->LibelleClasse }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Date d'abandon</label>
                        <div class="input-with-icon">
                            <input type="date" id="dateAbandonInput" name="date_abandon" value="{{ date('Y-m-d') }}" class="form-control premium-input" required>
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                    </div>

                    <input type="hidden" name="status" value="abandon">

                    <div class="text-end">
                        <button type="submit" class="btn btn-success premium-btn px-4" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); border:none;"><i class="fa-solid fa-ban me-2"></i>Valider l'abandon</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Quick Add Parent (For Learner Form) -->
<div class="modal fade" id="modalAddParentQuick" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content modal-premium border-0">
            <div class="modal-header modal-header-premium bg-gradient-dark">
                <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-user-plus me-2 text-white"></i>Créer un Nouveau Parent</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('apprenants.parents') }}" method="POST" id="formAddParentQuick">
                    @csrf
                    
                    <div class="form-section-title mt-0">
                        <i class="fa-solid fa-id-card me-2 text-secondary"></i>Identité
                    </div>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Nom du parent</label>
                            <div class="input-with-icon">
                                <input type="text" class="form-control premium-input text-uppercase" name="nomParent" placeholder="Nom" required>
                                <i class="fa-solid fa-user"></i>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Prénom du parent</label>
                            <div class="input-with-icon">
                                <input type="text" class="form-control premium-input text-uppercase" name="prenomParent" placeholder="Prénoms" required>
                                <i class="fa-solid fa-user"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Sexe</label>
                            <div class="input-with-icon">
                                <select name="sexeParent" class="form-select premium-input" required>
                                    <option value="M">Masculin</option>
                                    <option value="F">Féminin</option>
                                </select>
                                <i class="fa-solid fa-venus-mars"></i>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Téléphone</label>
                            <div class="input-with-icon">
                                <input type="text" class="form-control premium-input" name="telephoneParent" placeholder="Ex: 0197000000" pattern="01[0-9]{8}" maxlength="10" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)" required>
                                <i class="fa-solid fa-phone"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-section-title">
                        <i class="fa-solid fa-map-location-dot me-2 text-secondary"></i>Contact & Localisation
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary mb-1">Email</label>
                        <div class="input-with-icon">
                            <input type="email" class="form-control premium-input" name="emailParent" placeholder="Ex: parent@gmail.com">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary mb-1">Profession</label>
                        <div class="input-with-icon">
                            <input type="text" class="form-control premium-input" name="professionParent" placeholder="Ex: Enseignant">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary mb-1">Adresse</label>
                        <div class="input-with-icon">
                            <input type="text" class="form-control premium-input" name="adresseParent" placeholder="Adresse complète">
                            <i class="fa-solid fa-map-pin"></i>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold text-secondary mb-1">Maison</label>
                            <div class="input-with-icon">
                                <input type="text" class="form-control premium-input" name="maisonParent" placeholder="Maison">
                                <i class="fa-solid fa-house-user"></i>
                            </div>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold text-secondary mb-1">Quartier</label>
                            <div class="input-with-icon">
                                <input type="text" class="form-control premium-input" name="quartier" placeholder="Quartier">
                                <i class="fa-solid fa-map"></i>
                            </div>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold text-secondary mb-1">Ville</label>
                            <div class="input-with-icon">
                                <input type="text" class="form-control premium-input" name="ville" placeholder="Ville">
                                <i class="fa-solid fa-city"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary mb-1">Revenu Mensuel (Facultatif)</label>
                        <div class="input-with-icon">
                            <input type="number" class="form-control premium-input" name="revenuMensuel" placeholder="0">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-dark premium-btn px-5" style="border-radius: 12px; background: linear-gradient(135deg, #0f172a 0%, #334155 100%); border:none;"><i class="fa-solid fa-check me-2"></i>Enregistrer le parent</button>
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
    function showAbandonDateForm(studentId) {
        $('#abandonDateDiv-' + studentId).toggleClass('d-none');
    }

    $(document).ready(function() {
        const STORAGE_KEY = 'opticlass_apprenants_tab';
        const tabMap = { inscription: 'inscription-tab', liste: 'liste-tab' };
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved && tabMap[saved]) {
            const el = document.getElementById(tabMap[saved]);
            if (el) bootstrap.Tab.getOrCreateInstance(el).show();
        }
        document.getElementById('apprenantsTabs')?.addEventListener('shown.bs.tab', function (e) {
            const key = Object.entries(tabMap).find(([, id]) => e.target.id === id)?.[0];
            if (key) localStorage.setItem(STORAGE_KEY, key);
        });

        // Handle global abandon form submission route mapping dynamically
        $('#formGlobalAbandon').on('submit', function(e) {
            let studentId = $('#selectApprenantAbandon').val();
            if(!studentId) {
                alert('Veuillez sélectionner un apprenant.');
                return false;
            }
            // Update form action with matching student status URL
            let actionUrl = "{{ url('/apprenants/update-status') }}/" + studentId;
            $(this).attr('action', actionUrl);
        });

        // AJAX submit for quick parent creation in learner creation form
        $('#formAddParentQuick').on('submit', function(e) {
            e.preventDefault();
            let form = $(this);
            let submitBtn = form.find('button[type="submit"]');
            let originalBtnText = submitBtn.html();
            
            // Disable submit button and show loading state
            submitBtn.prop('disabled', true);
            submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Veuillez patienter...');
            
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                dataType: 'json',
                timeout: 15000,
                success: function(response) {
                    if (response.success) {
                        let parent = response.parent;
                        // Build label
                        let parentLabel = parent.NomParent + ' ' + parent.PrenomParent + ' - ' + parent.TelephoneParent;
                        // Add to option list and auto-select
                        let option = new Option(parentLabel, parent.IdParent, true, true);
                        $('#selectParentDirect').append(option).trigger('change');
                        
                        // Close modal using vanilla Bootstrap 5 API
                        let modalEl = document.getElementById('modalAddParentQuick');
                        let modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (!modalInstance) {
                            modalInstance = new bootstrap.Modal(modalEl);
                        }
                        modalInstance.hide();
                        // Reset form
                        form.trigger('reset');
                        // Show success message
                        alert('Parent créé avec succès !');
                    } else {
                        alert('Une erreur est survenue lors de la création du parent: ' + (response.message || 'Erreur inconnue'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    console.error('Response:', xhr.responseJSON);
                    
                    let errMsg = 'Erreur lors de la création du parent.';
                    
                    if (xhr.status === 422) {
                        // Validation errors
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            let errorList = Object.keys(errors).map(key => {
                                return errors[key].join(', ');
                            }).join('\n');
                            errMsg = 'Erreurs de validation:\n' + errorList;
                        }
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    } else if (status === 'timeout') {
                        errMsg = 'La requête a expiré. Veuillez réessayer.';
                    }
                    
                    alert(errMsg);
                    console.error('Full error response:', xhr);
                },
                complete: function() {
                    // Re-enable submit button
                    submitBtn.prop('disabled', false);
                    submitBtn.html(originalBtnText);
                }
            });
        });

        // AJAX trigger to send late payment email notification to parent
        $('.btn-send-late-email').on('click', function(e) {
            e.preventDefault();
            let button = $(this);
            let studentId = button.data('student-id');
            let studentName = button.data('student-name');
            let hasDelay = button.data('has-delay');

            if (hasDelay !== true && hasDelay !== "true") {
                alert("Cet apprenant n'a aucun retard de paiement.");
                return;
            }

            if (!confirm("Voulez-vous envoyer un rappel de paiement par email au parent de " + studentName + " ?")) {
                return;
            }

            // Save original button content and show loading state
            let originalContent = button.html();
            button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
            button.prop('disabled', true);

            $.ajax({
                url: "{{ url('/apprenants') }}/" + studentId + "/send-late-payment-email",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(response) {
                    // Restore button
                    button.html(originalContent);
                    button.prop('disabled', false);

                    if (response.success) {
                        alert(response.message);
                    } else {
                        alert("Erreur : " + response.message);
                    }
                },
                error: function(xhr) {
                    // Restore button
                    button.html(originalContent);
                    button.prop('disabled', false);

                    let errMsg = "Erreur lors de l'envoi de l'email.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    alert(errMsg);
                }
            });
        });

        // Instant search / filter as user types (dynamic client-side filtering)
        $('#searchApprenant').on('input', function() {
            let value = $(this).val().toLowerCase().trim();
            let visibleRows = 0;
            
            $('table.premium-table tbody tr').each(function() {
                // Ignore the empty/no-records row
                if ($(this).hasClass('no-records-row')) {
                    return;
                }
                
                // Extract student name and prenom
                let nameSpan = $(this).find('td:first-child span.fw-bold');
                let prenomSpan = $(this).find('td:first-child span.text-slate-500');
                
                if (nameSpan.length && prenomSpan.length) {
                    let fullName = (nameSpan.text() + ' ' + prenomSpan.text()).toLowerCase();
                    let name = nameSpan.text().toLowerCase();
                    let prenom = prenomSpan.text().toLowerCase();
                    
                    if (name.includes(value) || prenom.includes(value) || fullName.includes(value)) {
                        $(this).show();
                        visibleRows++;
                    } else {
                        $(this).hide();
                    }
                }
            });
            
            // Handle display when no student matches the filter
            let noRecordsRow = $('table.premium-table tbody tr.no-records-row');
            if (visibleRows === 0) {
                if (noRecordsRow.length === 0) {
                    $('table.premium-table tbody').append(`
                        <tr class="no-records-row">
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-users-slash fs-2 d-block mb-2 text-slate-400 opacity-50"></i>
                                Aucun apprenant ne correspond à votre recherche.
                            </td>
                        </tr>
                    `);
                } else {
                    noRecordsRow.show();
                }
            } else {
                noRecordsRow.hide();
            }
        });

        // Trigger input event once on page load if search already has a value
        if ($('#searchApprenant').val().trim() !== '') {
            setTimeout(function() {
                $('#searchApprenant').trigger('input');
            }, 100);
        }
    });
</script>
@endsection
