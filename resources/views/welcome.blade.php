@extends('layouts.app')

@section('title', Auth::user() && Auth::user()->role === 'parent' ? 'Portail Parent' : 'Tableau de bord')

@section('page-title', Auth::user() && Auth::user()->role === 'parent' ? 'Espace Parent' : 'Tableau de bord')

@section('content')
@if(Auth::user() && Auth::user()->role === 'parent')
    <!-- Premium Parent Portal View -->
    <div class="row mb-4 animate-fade-in">
        <div class="col-12">
            <div class="parent-welcome-banner">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="parent-welcome-icon">
                        <i class="fa-solid fa-users-rectangle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h2 class="fw-bold text-dark mb-1">Bienvenue, {{ $parent->PrenomParent }} {{ $parent->NomParent }}</h2>
                        <p class="text-muted mb-0">Suivez la scolarité, les notes et la situation financière de vos enfants en temps réel.</p>
                        <div class="dashboard-welcome-meta mt-3">
                            <span class="dashboard-meta-chip" style="background: rgba(21, 114, 232, 0.08); border-color: rgba(21, 114, 232, 0.15); color: #1e3a8a;">
                                <i class="fa-regular fa-calendar-days"></i> Année {{ $currentYearLibelle }}
                            </span>
                            @if(!empty($childrenData))
                                <span class="dashboard-meta-chip" style="background: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.15); color: #047857;">
                                    <i class="fa-solid fa-children"></i> {{ count($childrenData) }} {{ Str::plural('enfant', count($childrenData)) }} inscrit{{ count($childrenData) > 1 ? 's' : '' }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('payment_success_receipt_id'))
        <style>
            .content-wrapper > .alert-success {
                display: none !important;
            }
        </style>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-4 animate-fade-in" role="alert" style="border-left: 5px solid #10b981 !important; background: #fff;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-circle-check fs-3"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Paiement effectué avec succès !</h6>
                        <p class="text-muted mb-0 small">Votre paiement en ligne a été enregistré et validé avec succès. Vous pouvez télécharger votre reçu officiel ci-contre.</p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('paiements.recu', session('payment_success_receipt_id')) }}" target="_blank" class="btn btn-success fw-bold rounded-pill px-4 py-2 shadow-sm d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-file-invoice-dollar fs-5"></i> Télécharger le reçu (PDF)
                    </a>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(empty($childrenData))
        <div class="card premium-card border-0 text-center py-5 bg-white">
            <div class="card-body">
                <i class="fa-solid fa-child-reaching text-secondary fs-1 d-block mb-3"></i>
                <h4 class="fw-bold text-dark">Aucun enfant lié</h4>
                <p class="text-muted">Aucun apprenant n'est actuellement lié à votre compte parent pour l'année scolaire en cours. Veuillez contacter l'administration de l'établissement.</p>
            </div>
        </div>
    @else
        <!-- Tabs for Switching Between Children -->
        <div class="row g-4 animate-fade-in">
            <div class="col-12 col-xl-3">
                <div class="card premium-card border-0 p-3 bg-white shadow-sm" id="v-pills-tab-card" style="max-height: 400px; display: flex; flex-direction: column;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-secondary text-uppercase mb-0"><i class="fa-solid fa-children me-2"></i>Vos Enfants</h6>
                        <span class="badge bg-primary rounded-pill px-2 py-1 small">{{ count($childrenData) }}</span>
                    </div>

                    <!-- Instant Search Bar -->
                    <div class="mb-3 position-relative">
                        <input type="text" id="parent-child-search" class="form-control form-control-sm rounded-pill px-3 ps-4 border-light bg-light" placeholder="Rechercher un enfant..." style="font-size: 12px; font-weight: 500; height: 32px;">
                        <i class="fa-solid fa-magnifying-glass position-absolute text-muted" style="left: 14px; top: 50%; transform: translateY(-50%); font-size: 11px; pointer-events: none;"></i>
                    </div>

                    <!-- Scrollable Container -->
                    <style>
                        .parent-children-scroll-container {
                            max-height: 250px;
                            overflow-y: auto;
                            scrollbar-width: thin;
                            scrollbar-color: #cbd5e1 #f8fafc;
                            padding-right: 4px;
                            overscroll-behavior: contain;
                        }
                        .parent-children-scroll-container::-webkit-scrollbar {
                            width: 5px;
                        }
                        .parent-children-scroll-container::-webkit-scrollbar-track {
                            background: #f8fafc;
                            border-radius: 10px;
                        }
                        .parent-children-scroll-container::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 10px;
                        }
                        .parent-children-scroll-container::-webkit-scrollbar-thumb:hover {
                            background: #94a3b8;
                        }
                        @media (max-width: 1199.98px) {
                            .parent-children-scroll-container {
                                max-height: 130px !important;
                            }
                            #v-pills-tab-card {
                                max-height: 250px !important;
                            }
                        }
                    </style>
                    <div class="nav flex-column nav-pills gap-2 parent-children-scroll-container" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        @foreach($childrenData as $index => $data)
                            @php
                                $isActiveChild = (string) $activeChildId === (string) $data['child']->IdApprenant;
                            @endphp
                            <button class="nav-link parent-child-tab text-start d-flex align-items-center gap-3 py-2 px-3 {{ $isActiveChild ? 'active' : '' }}" 
                                    id="v-pills-child-tab-{{ $data['child']->IdApprenant }}" 
                                    data-bs-toggle="pill" 
                                    data-bs-target="#v-pills-child-{{ $data['child']->IdApprenant }}" 
                                    data-child-name="{{ $data['child']->NomApprenant }} {{ $data['child']->PrenomApprenant }}"
                                    type="button" 
                                    role="tab" 
                                    aria-controls="v-pills-child-{{ $data['child']->IdApprenant }}" 
                                    aria-selected="{{ $isActiveChild ? 'true' : 'false' }}">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($data['child']->PrenomApprenant) }}&background=1e3a8a&color=fff&rounded=true" width="32" height="32" class="rounded-circle">
                                <div style="min-width: 0; flex: 1;">
                                    <span class="fw-bold d-block text-dark small text-truncate" style="font-size: 12px;">{{ $data['child']->NomApprenant }}</span>
                                    <span class="text-muted small text-truncate d-block" style="font-size: 11px;">{{ $data['child']->PrenomApprenant }}</span>
                                </div>
                            </button>
                        @endforeach
                        <div id="parent-no-child-found" class="text-center py-3 text-muted d-none" style="font-size: 12px;">
                            <i class="fa-solid fa-user-slash fs-6 d-block mb-1 opacity-70"></i>
                            Aucun résultat
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-9">
                <div class="tab-content" id="v-pills-tabContent">
                    @foreach($childrenData as $index => $data)
                        @php
                            $isActiveChild = (string) $activeChildId === (string) $data['child']->IdApprenant;
                        @endphp
                        <div class="tab-pane fade {{ $isActiveChild ? 'show active' : '' }}" 
                             id="v-pills-child-{{ $data['child']->IdApprenant }}" 
                             role="tabpanel" 
                             aria-labelledby="v-pills-child-tab-{{ $data['child']->IdApprenant }}" 
                             tabindex="0">
                             
                            <!-- Style override for child sub-tabs -->
                            <style>
                                .premium-subtabs-nav {
                                    display: flex;
                                    flex-wrap: wrap;
                                    gap: 8px;
                                    background: #f8fafc;
                                    padding: 6px;
                                    border-radius: 12px;
                                    border: 1px solid #e2e8f0;
                                }
                                .premium-subtabs-nav .nav-link {
                                    color: #475569;
                                    border: none;
                                    border-radius: 8px;
                                    font-weight: 600;
                                    padding: 10px 20px;
                                    transition: all 0.2s ease;
                                }
                                .premium-subtabs-nav .nav-link:hover {
                                    background: #e2e8f0;
                                    color: #1e3a8a;
                                }
                                .premium-subtabs-nav .nav-link.active {
                                    background: #1e3a8a !important;
                                    color: #fff !important;
                                    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                                }
                            </style>

                            <!-- Identity Summary Header -->
                            <div class="card premium-card border-0 p-3 mb-4 bg-white shadow-sm">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($data['child']->PrenomApprenant) }}&background=1e3a8a&color=fff&rounded=true&size=60" class="rounded-circle shadow-sm">
                                        <div>
                                            <h4 class="fw-bold text-dark mb-0">{{ $data['child']->NomApprenant }} {{ $data['child']->PrenomApprenant }}</h4>
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold small mt-1">
                                                <i class="fa-solid fa-graduation-cap me-1"></i> {{ $data['inscription']->classe->LibelleClasse ?? 'Non assignée' }}
                                            </span>
                                        </div>
                                    </div>
                                    @if(isset($data['bulletin_record']))
                                        @php $br = $data['bulletin_record']; @endphp
                                        <div class="d-flex gap-2">
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fs-7">
                                                Moyenne : <strong>{{ $br->moyenne_generale !== null ? number_format($br->moyenne_generale, 2) : '—' }} / 20</strong>
                                            </span>
                                            <span class="badge bg-info-subtle text-info rounded-pill px-3 py-2 fs-7">
                                                Rang : <strong>{{ $br->rang ? $br->rang . ($br->rang == 1 ? 'er' : 'e') : '—' }}</strong>
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Sub-tabs Nav (Styled like standard premium-tabs) -->
                            <div class="card premium-card border-0 shadow-sm mb-4">
                                <div class="card-body p-0">
                                    <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="childTab-{{ $data['child']->IdApprenant }}" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active py-3 fw-bold" id="tab-info-lnk-{{ $data['child']->IdApprenant }}" data-bs-toggle="tab" data-bs-target="#tab-info-{{ $data['child']->IdApprenant }}" type="button" role="tab" aria-controls="tab-info-{{ $data['child']->IdApprenant }}" aria-selected="true">
                                                <i class="fa-solid fa-user me-2"></i>Fiche & Profil
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link py-3 fw-bold" id="tab-notes-lnk-{{ $data['child']->IdApprenant }}" data-bs-toggle="tab" data-bs-target="#tab-notes-{{ $data['child']->IdApprenant }}" type="button" role="tab" aria-controls="tab-notes-{{ $data['child']->IdApprenant }}" aria-selected="false">
                                                <i class="fa-solid fa-graduation-cap me-2"></i>Évaluations & Notes
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link py-3 fw-bold" id="tab-bulletin-lnk-{{ $data['child']->IdApprenant }}" data-bs-toggle="tab" data-bs-target="#tab-bulletin-{{ $data['child']->IdApprenant }}" type="button" role="tab" aria-controls="tab-bulletin-{{ $data['child']->IdApprenant }}" aria-selected="false">
                                                <i class="fa-solid fa-file-invoice me-2"></i>Résultats & Bulletins
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link py-3 fw-bold" id="tab-finances-lnk-{{ $data['child']->IdApprenant }}" data-bs-toggle="tab" data-bs-target="#tab-finances-{{ $data['child']->IdApprenant }}" type="button" role="tab" aria-controls="tab-finances-{{ $data['child']->IdApprenant }}" aria-selected="false">
                                                <i class="fa-solid fa-sack-dollar me-2"></i>Situation Financière
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link py-3 fw-bold" id="tab-absences-lnk-{{ $data['child']->IdApprenant }}" data-bs-toggle="tab" data-bs-target="#tab-absences-{{ $data['child']->IdApprenant }}" type="button" role="tab" aria-controls="tab-absences-{{ $data['child']->IdApprenant }}" aria-selected="false">
                                                <i class="fa-solid fa-calendar-check me-2"></i>Présences & Absences
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="tab-content bg-transparent border-0 p-0">
                                <!-- TAB 1: PROFILE & INFORMATION -->
                                <div class="tab-pane fade show active" id="tab-info-{{ $data['child']->IdApprenant }}" role="tabpanel" aria-labelledby="tab-info-lnk-{{ $data['child']->IdApprenant }}">
                                    <div class="row g-4">
                                        <div class="col-12 col-md-6">
                                            <div class="card premium-card border-0 p-4 bg-white h-100">
                                                <h5 class="fw-bold text-secondary mb-4"><i class="fa-solid fa-id-card text-primary me-2"></i>Fiche d'identité</h5>
                                                <div class="text-center mb-4">
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($data['child']->PrenomApprenant) }}&background=1e3a8a&color=fff&rounded=true&size=100" class="rounded-circle shadow-sm">
                                                </div>
                                                <div class="border-top pt-3">
                                                    <div class="d-flex justify-content-between mb-3">
                                                        <span class="text-muted">Nom complet:</span>
                                                        <span class="fw-bold text-dark">{{ $data['child']->NomApprenant }} {{ $data['child']->PrenomApprenant }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-3">
                                                        <span class="text-muted">Classe:</span>
                                                        <span class="fw-bold text-dark">{{ $data['inscription']->classe->LibelleClasse ?? 'Non assignée' }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-3">
                                                        <span class="text-muted">Sexe:</span>
                                                        <span class="fw-bold text-dark">{{ $data['child']->SexeApprenant === 'M' ? 'Masculin' : 'Féminin' }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-0">
                                                        <span class="text-muted">Date de naissance:</span>
                                                        <span class="fw-bold text-dark">{{ $data['child']->DateNaisApprenant ? date('d/m/Y', strtotime($data['child']->DateNaisApprenant)) : 'Non spécifiée' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="card premium-card border-0 p-4 bg-white h-100">
                                                <h5 class="fw-bold text-secondary mb-4"><i class="fa-solid fa-chart-line text-primary me-2"></i>Aperçu de la scolarité</h5>
                                                <div class="p-3 border rounded-4 bg-light mb-3">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <i class="fa-solid fa-file-invoice text-success fs-3"></i>
                                                        <div>
                                                            <span class="small text-muted d-block">Situation financière :</span>
                                                            @if($data['reste_total'] <= 0)
                                                                <strong class="text-success">Scolarité entièrement soldée</strong>
                                                            @else
                                                                <strong class="text-danger">Reste à payer : {{ number_format($data['reste_total'], 0, ',', ' ') }} FCFA</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-3 border rounded-4 bg-light">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <i class="fa-solid fa-calendar-check text-warning fs-3"></i>
                                                        <div>
                                                            <span class="small text-muted d-block">Présences & Assiduité :</span>
                                                            @if($data['absences']->count() == 0)
                                                                <strong class="text-success">Aucune absence signalée</strong>
                                                            @else
                                                                <strong class="text-warning">{{ $data['absences']->count() }} {{ Str::plural('absence', $data['absences']->count()) }} enregistrée{{ $data['absences']->count() > 1 ? 's' : '' }}</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                     <!-- TAB 2: GRADES & EVALUATIONS -->
                                <div class="tab-pane fade" id="tab-notes-{{ $data['child']->IdApprenant }}" role="tabpanel" aria-labelledby="tab-notes-lnk-{{ $data['child']->IdApprenant }}">
                                    <div class="row g-4">
                                        <div class="col-12">
                                            <div class="card premium-card border-0 bg-white shadow-sm">
                                                <div class="premium-card-header bg-primary d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                    <span><i class="fa-solid fa-graduation-cap me-2"></i>Notes & Évaluations</span>
                                                </div>
                                                <div class="card-body p-0">
                                                    <!-- Filter & Sort Controls -->
                                                    <div class="p-2 bg-light border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-secondary small fw-bold"><i class="fa-solid fa-filter me-1"></i> Filtrer :</span>
                                                            <form method="GET" action="{{ route('dashboard') }}" class="d-inline-flex align-items-center gap-2">
                                                                 <input type="hidden" name="active_child_id" value="{{ $data['child']->IdApprenant }}">
                                                                 <select name="type_evaluation_id" onchange="this.form.submit()" class="form-select form-select-sm rounded-pill border-0 shadow-sm eval-filter-select" data-child-id="{{ $data['child']->IdApprenant }}" style="width: auto; font-size: 12px; font-weight: 600; min-width: 140px; cursor: pointer;">
                                                                     @foreach($data['uniqueTypes'] as $ut)
                                                                         <option value="{{ $ut->id_type_evaluation }}" {{ (string) $data['selectedTypeEvalId'] === (string) $ut->id_type_evaluation ? 'selected' : '' }}>
                                                                             {{ $ut->libelle_type_evaluation }}
                                                                         </option>
                                                                     @endforeach
                                                                 </select>
                                                             </form>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-secondary small fw-bold"><i class="fa-solid fa-sort me-1"></i> Trier :</span>
                                                            <button class="btn btn-sm btn-white border bg-white rounded-pill px-3 py-1 shadow-sm eval-sort-btn" data-child-id="{{ $data['child']->IdApprenant }}" data-sort-dir="none" style="font-size: 12px; font-weight: 600;">
                                                                <span class="sort-text">Par type (Défaut)</span> <i class="fa-solid fa-sort ms-1 text-muted"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="table-responsive" style="max-height: 450px;">
                                                        <table class="table premium-table mb-0 align-middle">
                                                            <thead>
                                                                <tr>
                                                                    <th>Matière / Cours</th>
                                                                    <th>Type d'Évaluation</th>
                                                                    <th>Note Obtenue</th>
                                                                    <th>Date de Saisie</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse($data['notes'] as $note)
                                                                    <tr class="note-row-{{ $data['child']->IdApprenant }}" 
                                                                        data-eval-id="{{ $note->id_type_evaluation }}" 
                                                                        data-eval-libelle="{{ $note->typeEvaluation->libelle_type_evaluation ?? '' }}"
                                                                        data-date="{{ $note->date_note }}"
                                                                        data-note="{{ $note->note }}">
                                                                        <td class="fw-bold text-dark">{{ $note->lecon->cours->libellecours ?? 'Non spécifié' }}</td>
                                                                        <td>
                                                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1">{{ $note->typeEvaluation->libelle_type_evaluation ?? 'Non spécifié' }}</span>
                                                                        </td>
                                                                        <td>
                                                                            <span class="badge {{ $note->note >= 10 ? 'bg-success' : 'bg-danger' }} text-white font-monospace px-3 py-1 fs-6 rounded-pill">{{ number_format($note->note, 2) }} / 20</span>
                                                                        </td>
                                                                        <td class="text-secondary font-monospace">{{ date('d/m/Y', strtotime($note->date_note)) }}</td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="4" class="text-center py-5 text-muted">
                                                                            <i class="fa-solid fa-folder-open fs-3 d-block mb-2"></i>
                                                                            Aucune note saisie pour le moment.
                                                                        </td>
                                                                    </tr>
                                                                @endforelse
                                                                <tr class="no-match-row-{{ $data['child']->IdApprenant }} d-none">
                                                                    <td colspan="4" class="text-center py-4 text-muted">
                                                                        <i class="fa-solid fa-magnifying-glass fs-4 d-block mb-2 text-secondary"></i>
                                                                        Aucune note ne correspond à ce type d'évaluation.
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="tab-bulletin-{{ $data['child']->IdApprenant }}" role="tabpanel" aria-labelledby="tab-bulletin-lnk-{{ $data['child']->IdApprenant }}">
                                     <div class="row g-4">
                                            <!-- Suivi de l'évaluation & Visa Parent -->
                                            @if(isset($data['bulletin_record']))
                                                @php
                                                    $br = $data['bulletin_record'];
                                                @endphp
                                                <div class="col-12">
                                                    <div class="card premium-card border-0 bg-white shadow-sm">
                                                        <div class="premium-card-header bg-success d-flex justify-content-between align-items-center">
                                                            <span><i class="fa-solid fa-file-signature me-2"></i>Visa des parents (Lu & Approuvé)</span>
                                                            <span class="badge bg-white text-success rounded-pill px-3 py-1 fw-bold small">Officiel</span>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row g-3 align-items-center">
                                                                <div class="col-12 col-md-8">
                                                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                                                            Moyenne générale : <strong class="fs-6">{{ $br->moyenne_generale !== null ? number_format($br->moyenne_generale, 2) : '—' }} / 20</strong>
                                                                        </span>
                                                                        <span class="badge bg-info-subtle text-info rounded-pill px-3 py-2">
                                                                            Rang : <strong class="fs-6">{{ $br->rang ? $br->rang . ($br->rang == 1 ? 'er' : 'e') : '—' }}</strong>
                                                                        </span>
                                                                        @if($br->avis_enseignant)
                                                                            <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2">
                                                                                Avis enseignant : <strong class="fs-6">{{ $br->avis_enseignant }}</strong>
                                                                            </span>
                                                                        @endif
                                                                        @if($data['inscription']->decision_annuelle)
                                                                             <span class="badge {{ $data['inscription']->decision_annuelle === 'Admis' ? 'bg-success-subtle text-success' : ($data['inscription']->decision_annuelle === 'Redouble' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning') }} rounded-pill px-3 py-2">
                                                                                 Décision de Fin d'Année : <strong class="fs-6">{{ $data['inscription']->decision_annuelle }}</strong>
                                                                             </span>
                                                                        @endif
                                                                    </div>
                                                                    @if($br->appreciation_enseignant)
                                                                        <div class="p-3 bg-light rounded-4 border-start border-4 border-success mb-2">
                                                                            <span class="small text-muted d-block fw-bold mb-1">Appréciation de l'enseignant :</span>
                                                                            <p class="mb-0 text-dark fw-semibold" style="font-style: italic;">"{{ $br->appreciation_enseignant }}"</p>
                                                                        </div>
                                                                    @endif
                                                                    @if($data['inscription']->commentaire_annuel)
                                                                        <div class="p-3 bg-light rounded-4 border-start border-4 border-primary">
                                                                            <span class="small text-muted d-block fw-bold mb-1">Commentaire de Fin d'Année :</span>
                                                                            <p class="mb-0 text-dark fw-semibold" style="font-style: italic;">"{{ $data['inscription']->commentaire_annuel }}"</p>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                                <div class="col-12 col-md-4 text-md-end">
                                                                    @if($br->parent_signed)
                                                                        <div class="alert alert-success d-inline-block py-2 px-3 mb-0 rounded-pill shadow-sm">
                                                                            <i class="fa-solid fa-circle-check text-success me-1"></i> Bulletin signé en ligne le {{ date('d/m/Y H:i', strtotime($br->parent_signed_at)) }}
                                                                        </div>
                                                                    @else
                                                                        <form method="POST" action="{{ route('parent.bulletin.sign', $br->id_bulletin) }}" class="d-inline">
                                                                            @csrf
                                                                            <button type="submit" class="btn premium-btn premium-btn-success rounded-pill px-4 py-3 fw-bold shadow">
                                                                                <i class="fa-solid fa-signature me-2"></i> Marquer Lu & Approuvé
                                                                            </button>
                                                                        </form>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Bulletin Officiel Preview / Lock -->
                                            @if($data['reste_total'] > 0)
                                                <div class="col-12 mt-3">
                                                    <div class="card premium-card border-0 bg-white shadow-sm">
                                                        <div class="premium-card-header bg-danger-subtle text-danger d-flex justify-content-between align-items-center">
                                                            <span><i class="fa-solid fa-lock me-2"></i>Aperçu du Bulletin Officiel</span>
                                                            <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-bold small">Verrouillé</span>
                                                        </div>
                                                        <div class="card-body p-5 text-center">
                                                            <i class="fa-solid fa-lock text-danger fs-1 d-block mb-3 opacity-75"></i>
                                                            <h5 class="fw-bold text-dark">Bulletin Officiel non disponible</h5>
                                                            <p class="text-muted mb-0">L'aperçu et le téléchargement du bulletin officiel ne sont pas accessibles en ligne. Veuillez vous adresser directement à la direction de l'établissement.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                @if(!empty($data['bulletin']))
                                                    <div class="col-12">
                                                        <div class="card premium-card border-0 bg-white shadow-sm mt-3">
                                                            <div class="premium-card-header bg-primary d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                                <span><i class="fa-solid fa-file-invoice me-2"></i>Aperçu du Bulletin Officiel</span>
                                                                @php
                                                                    $initialTypeEvalId = $data['selectedTypeEvalId'];
                                                                @endphp
                                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                                    <form method="GET" action="{{ route('dashboard') }}" class="d-inline-flex align-items-center gap-2">
                                                                        <input type="hidden" name="active_child_id" value="{{ $data['child']->IdApprenant }}">
                                                                        <select name="type_evaluation_id" onchange="this.form.submit()" class="form-select form-select-sm border-0 rounded-pill px-3 py-1 bg-white text-dark shadow-sm parent-bulletin-select" data-child-id="{{ $data['child']->IdApprenant }}" data-inscription-id="{{ $data['inscription']->IdInscription }}" style="width: auto; min-width: 150px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                                                            @foreach($data['uniqueTypes'] as $ut)
                                                                                <option value="{{ $ut->id_type_evaluation }}" {{ (string) $data['selectedTypeEvalId'] === (string) $ut->id_type_evaluation ? 'selected' : '' }}>
                                                                                    {{ $ut->libelle_type_evaluation }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </form>
                                                                    <a href="{{ route('notes.bulletin.preview', $data['inscription']->IdInscription) }}?print=1{{ $initialTypeEvalId ? '&type_evaluation_id=' . $initialTypeEvalId : '' }}" target="_blank" class="btn btn-sm btn-light text-success fw-bold rounded-pill px-3 shadow-sm parent-print-btn" data-child-id="{{ $data['child']->IdApprenant }}">
                                                                        <i class="fa-solid fa-print me-1"></i> Imprimer
                                                                    </a>
                                                                    <a href="{{ route('notes.bulletin.download', $data['inscription']->IdInscription) }}{{ $initialTypeEvalId ? '?type_evaluation_id=' . $initialTypeEvalId : '' }}" class="btn btn-sm btn-light text-primary fw-bold rounded-pill px-3 shadow-sm parent-download-btn" data-child-id="{{ $data['child']->IdApprenant }}">
                                                                        <i class="fa-solid fa-file-pdf me-1"></i> PDF
                                                                    </a>
                                                                    <form method="POST" action="{{ route('notes.bulletin.email', $data['inscription']->IdInscription) }}{{ $initialTypeEvalId ? '?type_evaluation_id=' . $initialTypeEvalId : '' }}" class="d-inline parent-email-form" data-child-id="{{ $data['child']->IdApprenant }}">
                                                                        @csrf
                                                                        <input type="hidden" name="type_evaluation_id" class="parent-email-eval-input" data-child-id="{{ $data['child']->IdApprenant }}" value="{{ $initialTypeEvalId }}">
                                                                        <button type="submit" class="btn btn-sm btn-light text-info fw-bold rounded-pill px-3 shadow-sm">
                                                                            <i class="fa-solid fa-envelope me-1"></i> Email
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                            <div class="card-body p-3 p-md-4 overflow-auto">
                                                                @include('notes.partials.bulletin_styles')
                                                                <div class="border rounded-4 bg-white shadow-sm" id="student-bulletin-{{ $data['child']->IdApprenant }}">
                                                                    @include('notes.partials.bulletin_body', $data['bulletin'])
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-12">
                                                        <div class="alert alert-info text-center py-4 rounded-4 mt-3">
                                                            <i class="fa-solid fa-info-circle fs-4 d-block mb-2 text-info"></i>
                                                            Aucun bulletin compilé n'est encore disponible pour cette période d'évaluation.
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif
                                    </div>
                                </div>

                                <!-- TAB 3: FINANCES -->
                                <div class="tab-pane fade" id="tab-finances-{{ $data['child']->IdApprenant }}" role="tabpanel" aria-labelledby="tab-finances-lnk-{{ $data['child']->IdApprenant }}">
                                    <div class="row g-4">
                                        <div class="col-12 col-md-6 mx-auto">
                                            <div class="card premium-card border-0 p-4 bg-white shadow-sm text-center">
                                                <h5 class="fw-bold text-secondary mb-3"><i class="fa-solid fa-sack-dollar text-primary me-2"></i>Situation Financière</h5>
                                                <div class="py-3">
                                                    @if($data['reste_total'] <= 0)
                                                        <span class="badge bg-success-subtle text-success fs-5 px-3 py-2 rounded-pill mb-3">
                                                            <i class="fa-solid fa-circle-check me-2"></i>Scolarité à jour
                                                        </span>
                                                    @else
                                                        @if($data['reste_tranche'] > 0)
                                                            <span class="badge bg-danger-subtle text-danger fs-5 px-3 py-2 rounded-pill mb-3">
                                                                <i class="fa-solid fa-triangle-exclamation me-2"></i>Retard sur tranche
                                                            </span>
                                                        @else
                                                            <span class="badge bg-warning-subtle text-warning fs-5 px-3 py-2 rounded-pill mb-3">
                                                                <i class="fa-solid fa-circle-check me-2"></i>Solde Restant
                                                            </span>
                                                        @endif

                                                        @php
                                                        $totalRemainingAll = collect($data['payment_balances'])->sum('remaining');
                                                    @endphp
                                                    <h2 class="fw-bold text-dark font-monospace mb-1">{{ number_format($totalRemainingAll, 0, ',', ' ') }} FCFA</h2>
                                                    <p class="text-muted small mb-3">Reste total à solder pour cette année scolaire.</p>

                                                    @if($data['reste_tranche'] > 0)
                                                        <div class="alert alert-danger py-2 px-3 mb-0 rounded-4 text-start d-flex align-items-center gap-2">
                                                            <i class="fa-solid fa-circle-exclamation text-danger fs-5"></i>
                                                            <div>
                                                                <small class="text-danger fw-bold d-block">Retard exigible :</small>
                                                                <strong class="font-monospace text-danger">{{ number_format($data['reste_tranche'], 0, ',', ' ') }} FCFA</strong>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="alert alert-success py-2 px-3 mb-0 rounded-4 text-start d-flex align-items-center gap-2">
                                                            <i class="fa-solid fa-circle-check text-success fs-5"></i>
                                                            <div>
                                                                <small class="text-success fw-bold d-block">Tranches exigibles :</small>
                                                                <strong class="text-success">À jour</strong>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @php
                                                        $hasUnpaidFrais = collect($data['payment_balances'])->contains(function($pb) {
                                                            return $pb['remaining'] > 0;
                                                        });
                                                    @endphp
                                                    @if($hasUnpaidFrais)
                                                        <div class="mt-3">
                                                            <button class="btn premium-btn premium-btn-primary w-100" data-bs-toggle="collapse" data-bs-target="#payOnlineCollapse{{ $data['child']->IdApprenant }}">
                                                                <i class="fa-solid fa-credit-card me-2"></i>Payer en ligne
                                                            </button>
                                                            <div class="collapse mt-2" id="payOnlineCollapse{{ $data['child']->IdApprenant }}">
                                                                <div class="p-3 border rounded-4 bg-light shadow-sm text-start">
                                                                    <form action="{{ route('parent.payment.initiate') }}" method="POST">
                                                                        @csrf
                                                                        <input type="hidden" name="inscription_id" value="{{ $data['inscription']->IdInscription }}">
                                                                        
                                                                        <div class="mb-2">
                                                                            <label class="form-label small fw-bold text-secondary">Type de frais</label>
                                                                            <select name="type_paiement_id" class="form-select form-select-sm premium-input" required>
                                                                                @foreach($data['payment_balances'] as $pb)
                                                                                    @if($pb['remaining'] > 0)
                                                                                        <option value="{{ $pb['type_id'] }}">
                                                                                            {{ $pb['libelle'] }} ({{ number_format($pb['remaining'], 0, ',', ' ') }} F restants)
                                                                                        </option>
                                                                                    @endif
                                                                                @endforeach
                                                                            </select>
                                                                        </div>

                                                                        <div class="mb-2">
                                                                            <label class="form-label small fw-bold text-secondary">Montant (FCFA)</label>
                                                                            <input type="number" name="amount" min="100" class="form-control form-control-sm premium-input font-monospace" placeholder="Ex: 50000" required>
                                                                        </div>

                                                                        <button type="submit" class="btn btn-sm premium-btn btn-success w-100 mt-2">
                                                                            <i class="fa-solid fa-credit-card me-2"></i>Confirmer & Payer
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tranches Breakdown Table -->
                                        <div class="col-12">
                                            <div class="card premium-card border-0 bg-white shadow-sm mt-3">
                                                <div class="premium-card-header bg-success text-white">
                                                    <span><i class="fa-solid fa-list-check me-2"></i>Échéances et Suivi des Tranches de Scolarité</span>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive">
                                                        <table class="table premium-table mb-0 align-middle">
                                                            <thead>
                                                                <tr>
                                                                    <th>Tranche / Période</th>
                                                                    <th>Date Limite de Paiement</th>
                                                                    <th>Montant Exigé</th>
                                                                    <th>Montant Payé</th>
                                                                    <th>Reste dû</th>
                                                                    <th>Statut</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse($data['tranchesStatus'] as $ts)
                                                                    <tr>
                                                                        <td class="fw-bold text-dark">
                                                                            Tranche du {{ date('d/m/Y', strtotime($ts['tranche']->DateLimitePaiement)) }}
                                                                        </td>
                                                                        <td class="text-secondary font-monospace">
                                                                            {{ date('d/m/Y', strtotime($ts['tranche']->DateLimitePaiement)) }}
                                                                        </td>
                                                                        <td class="font-monospace fw-semibold text-dark">
                                                                            {{ number_format($ts['tranche']->MontantTranche, 0, ',', ' ') }} FCFA
                                                                        </td>
                                                                        <td class="font-monospace text-success fw-semibold">
                                                                            {{ number_format($ts['covered'], 0, ',', ' ') }} FCFA
                                                                        </td>
                                                                        <td class="font-monospace text-danger fw-bold">
                                                                            {{ number_format($ts['unpaid'], 0, ',', ' ') }} FCFA
                                                                        </td>
                                                                        <td>
                                                                            <span class="badge {{ $ts['status_class'] }} px-3 py-1 rounded-pill text-uppercase">
                                                                                {{ $ts['status_label'] }}
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="6" class="text-center py-5 text-muted">
                                                                            <i class="fa-solid fa-circle-info fs-3 d-block mb-2"></i>
                                                                            Aucune tranche configurée pour ce niveau.
                                                                        </td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Historique des Paiements -->
                                        <div class="col-12">
                                            <div class="card premium-card border-0 bg-white shadow-sm mt-3">
                                                <div class="premium-card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                                    <span><i class="fa-solid fa-receipt me-2"></i>Historique des Paiements & Reçus</span>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive">
                                                        <table class="table premium-table mb-0 align-middle">
                                                            <thead>
                                                                <tr>
                                                                    <th>Référence</th>
                                                                    <th>Type de Frais</th>
                                                                    <th>Date de Paiement</th>
                                                                    <th>Saisi le</th>
                                                                    <th class="text-end">Montant Payé</th>
                                                                    <th class="text-center" style="width: 120px;">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse($data['payments_history'] as $p)
                                                                    <tr>
                                                                        <td class="fw-bold text-dark font-monospace">
                                                                            #PAI-{{ str_pad($p->IdPaiement, 5, '0', STR_PAD_LEFT) }}
                                                                        </td>
                                                                        <td>
                                                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1 text-uppercase">
                                                                                {{ $p->typePaiement->LibelleTypePaiement ?? 'Frais' }}
                                                                            </span>
                                                                        </td>
                                                                        <td class="text-secondary font-monospace">
                                                                            {{ date('d/m/Y', strtotime($p->DatePaiement)) }}
                                                                        </td>
                                                                        <td class="text-muted font-monospace small">
                                                                            {{ $p->created_at ? $p->created_at->format('d/m/Y H:i') : date('d/m/Y', strtotime($p->DateSaisie)) }}
                                                                        </td>
                                                                        <td class="fw-bold text-dark font-monospace text-end">
                                                                            {{ number_format($p->MontantPaye, 0, ',', ' ') }} F
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <a href="{{ route('paiements.recu', $p->IdPaiement) }}" class="btn btn-sm btn-light text-primary fw-bold rounded-pill px-3 py-1 shadow-sm">
                                                                                <i class="fa-solid fa-file-pdf me-1"></i> Reçu
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="6" class="text-center py-5 text-muted">
                                                                            <i class="fa-solid fa-receipt fs-3 d-block mb-2 text-secondary"></i>
                                                                            Aucun paiement enregistré pour cette année scolaire.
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

                                <!-- TAB 4: ABSENCES -->
                                <div class="tab-pane fade" id="tab-absences-{{ $data['child']->IdApprenant }}" role="tabpanel" aria-labelledby="tab-absences-lnk-{{ $data['child']->IdApprenant }}">
                                    <div class="row g-4">
                                        <div class="col-12 col-md-6 mx-auto">
                                            <div class="card premium-card border-0 p-4 bg-white shadow-sm text-center">
                                                <h5 class="fw-bold text-secondary mb-3"><i class="fa-solid fa-calendar-check text-primary me-2"></i>Suivi des Absences</h5>
                                                <div class="py-3">
                                                    @if($data['absences']->count() == 0)
                                                        <span class="badge bg-success-subtle text-success fs-5 px-3 py-2 rounded-pill mb-3">
                                                            <i class="fa-solid fa-shield-halved me-2"></i>Aucune absence
                                                        </span>
                                                        <p class="text-muted small mb-0">Excellent ! Votre enfant est parfaitement assidu.</p>
                                                    @else
                                                        <span class="badge bg-warning-subtle text-warning fs-5 px-3 py-2 rounded-pill mb-3">
                                                            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $data['absences']->count() }} {{ Str::plural('absence', $data['absences']->count()) }}
                                                        </span>
                                                        <p class="text-muted small mb-0">Consultez l'historique détaillé des absences ci-dessous.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="card premium-card border-0 bg-white shadow-sm mt-3">
                                                <div class="premium-card-header bg-warning text-dark">
                                                    <span><i class="fa-solid fa-clock-rotate-left me-2"></i>Détail des Absences</span>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive">
                                                        <table class="table premium-table mb-0 align-middle">
                                                            <thead>
                                                                <tr>
                                                                    <th>Date de l'Absence</th>
                                                                    <th>Statut</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse($data['absences'] as $abs)
                                                                    <tr>
                                                                        <td class="fw-bold text-dark font-monospace">{{ date('d/m/Y', strtotime($abs->date)) }}</td>
                                                                        <td>
                                                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1"><i class="fa-solid fa-user-slash me-1"></i> Absent</span>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="2" class="text-center py-5 text-muted">
                                                                            <i class="fa-solid fa-circle-check text-success fs-3 d-block mb-2"></i>
                                                                            Aucune absence signalée.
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

                        </div>
                    @endforeach
                </div>
        </div>
    @endif

@else
    <!-- Standard Admin/Employee Dashboard View -->
    @php
        $isAdmin = Auth::user() && Auth::user()->role === 'admin';
        
        // Check if user has permission for a given refer
        $hasPermission = function($refer) use ($isAdmin) {
            if ($isAdmin) {
                return true;
            }
            
            $submenu = \Illuminate\Support\Facades\DB::table('submenus')
                ->where('refer', $refer)
                ->first();
                
            if (!$submenu) {
                return false;
            }
            
            return \Illuminate\Support\Facades\DB::table('user_menu_permissions')
                ->where('user_id', Auth::id())
                ->where('idsubmenu', $submenu->idsubmenu)
                ->exists();
        };

        $canAccessInscription = $hasPermission('creerApprenant.php');
        $canAccessPaiement = $hasPermission('paie.php');
        $canAccessImpaye = $hasPermission('impaye.php');
        $canAccessPresence = $hasPermission('presence.php');
    @endphp

    @php
        $hour = (int) date('H');
        $greeting = $hour < 12 ? 'Bonjour' : ($hour < 18 ? 'Bon après-midi' : 'Bonsoir');
        $schoolName = Auth::user()->ecole->name ?? 'votre établissement';
        $hasQuickActions = $canAccessInscription || $canAccessPaiement || $canAccessImpaye || $canAccessPresence;
        $subscription = Auth::user()->ecole ? Auth::user()->ecole->subscriptionSummary() : null;
    @endphp

    <!-- Welcome Banner -->
    <div class="dashboard-welcome-banner mb-4 animate-fade-in">
        <div class="dashboard-welcome-content">
            <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                <div>
                    <h2 class="dashboard-welcome-title">{{ $greeting }}, {{ Auth::user()->name }}</h2>
                    <p class="dashboard-welcome-subtitle">Voici un aperçu de l'activité de <strong>{{ $schoolName }}</strong> pour l'année scolaire {{ $currentYearLibelle }}.</p>
                    <div class="dashboard-welcome-meta">
                        <span class="dashboard-meta-chip"><i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::now()->translatedFormat('l j F Y') }}</span>
                        <span class="dashboard-meta-chip"><i class="fa-solid fa-school"></i> {{ $schoolName }}</span>
                    </div>
                </div>
                @if($canAccessInscription)
                    <a href="{{ url('/apprenants') }}" class="btn btn-light fw-bold rounded-pill px-4 py-2 shadow-sm align-self-center">
                        <i class="fa-solid fa-user-plus me-2 text-primary"></i>Nouvel apprenant
                    </a>
                @elseif($subscription && !$subscription['is_premium'] && Auth::user()->role === 'admin')
                    <a href="{{ route('subscription.upgrade') }}" class="btn btn-warning fw-bold rounded-pill px-4 py-2 shadow-sm align-self-center">
                        <i class="fa-solid fa-crown me-2"></i>Passer en Premium
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-4 animate-fade-in">
        @if($canAccessInscription)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="dashboard-stat-card stat-blue">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="dashboard-stat-label">Total Apprenants</span>
                            <p class="dashboard-stat-value">{{ number_format($totalApprenants, 0, ',', ' ') }}</p>
                        </div>
                        <div class="dashboard-stat-icon bg-blue-subtle text-blue">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat-card stat-violet">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="dashboard-stat-label">Classes Actives</span>
                        <p class="dashboard-stat-value">{{ number_format($totalClasses, 0, ',', ' ') }}</p>
                    </div>
                    <div class="dashboard-stat-icon" style="background: rgba(139, 92, 246, 0.1); color: #7c3aed;">
                        <i class="fa-solid fa-school"></i>
                    </div>
                </div>
            </div>
        </div>

        @if($canAccessInscription)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="dashboard-stat-card stat-emerald">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="dashboard-stat-label">Inscrits {{ $currentYearLibelle }}</span>
                            <p class="dashboard-stat-value">{{ number_format($totalInscriptions, 0, ',', ' ') }}</p>
                        </div>
                        <div class="dashboard-stat-icon bg-emerald-subtle text-emerald">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($canAccessPaiement)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="dashboard-stat-card stat-amber">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="dashboard-stat-label">Recettes {{ $currentYearLibelle }}</span>
                            <p class="dashboard-stat-value" style="font-size: 1.35rem;">{{ number_format($totalPaiements, 0, ',', ' ') }} <small class="text-muted fw-semibold" style="font-size: 0.75rem;">FCFA</small></p>
                        </div>
                        <div class="dashboard-stat-icon" style="background: rgba(245, 158, 11, 0.1); color: #d97706;">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="row g-4 animate-fade-in">
        @if($canAccessPaiement)
            <!-- Recent Payments -->
            <div class="col-12 col-lg-8">
                <div class="card premium-card border-0 bg-white">
                    <div class="premium-card-header">
                        <span><i class="fa-solid fa-receipt me-2"></i>Paiements Récents</span>
                        <a href="{{ url('/paiements') }}" class="btn btn-sm btn-light text-primary fw-semibold rounded-pill px-3">Tout voir</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table premium-table mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Apprenant</th>
                                        <th>Classe</th>
                                        <th>Date de Paiement</th>
                                        <th>Montant Payé</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPaiements as $paiement)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                        <i class="fa-solid fa-user text-secondary" style="font-size: 13px;"></i>
                                                    </div>
                                                    <div>
                                                        <span class="fw-bold d-block text-dark">{{ $paiement->inscription->apprenant->NomApprenant }}</span>
                                                        <small class="text-muted">{{ $paiement->inscription->apprenant->PrenomApprenant }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 font-monospace">{{ $paiement->inscription->classe->LibelleClasse }}</span>
                                            </td>
                                            <td class="text-secondary font-monospace">{{ date('d/m/Y', strtotime($paiement->DatePaiement)) }}</td>
                                            <td class="fw-bold text-dark font-monospace">{{ number_format($paiement->MontantPaye, 0, ',', ' ') }} FCFA</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fa-solid fa-inbox fs-2 d-block mb-2"></i>
                                                Aucun paiement enregistré pour le moment.
                                             </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Actions -->
        <div class="col-12 {{ $canAccessPaiement ? 'col-lg-4' : '' }}">
            <div class="card premium-card border-0 h-100 bg-white">
                <div class="premium-card-header">
                    <span><i class="fa-solid fa-bolt me-2"></i>Actions Rapides</span>
                </div>
                <div class="card-body p-4 d-flex flex-column gap-3">
                    @if($canAccessInscription)
                        <a href="{{ url('/apprenants') }}" class="dashboard-quick-action">
                            <div class="dashboard-quick-action-icon bg-primary-subtle text-primary">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <div>
                                <span class="fw-bold d-block text-dark">Nouvel Apprenant</span>
                                <small class="text-muted">Inscrire un élève et ses parents</small>
                            </div>
                        </a>
                    @endif

                    @if($canAccessPaiement || $canAccessImpaye)
                        <a href="{{ url('/paiements') }}" class="dashboard-quick-action">
                            <div class="dashboard-quick-action-icon bg-success-subtle text-success">
                                <i class="fa-solid fa-cash-register"></i>
                            </div>
                            <div>
                                <span class="fw-bold d-block text-dark">Enregistrer un Paiement</span>
                                <small class="text-muted">Saisir les frais de scolarité</small>
                            </div>
                        </a>
                    @endif

                    @if($canAccessImpaye)
                        <a href="{{ url('/paiements/impayes') }}" class="dashboard-quick-action">
                            <div class="dashboard-quick-action-icon" style="background: rgba(239, 68, 68, 0.1); color: #dc2626;">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                            <div>
                                <span class="fw-bold d-block text-dark">Suivi des Impayés</span>
                                <small class="text-muted">Consulter les retards de paiement</small>
                            </div>
                        </a>
                    @endif

                    @if($canAccessPresence)
                        <a href="{{ url('/presences') }}" class="dashboard-quick-action">
                            <div class="dashboard-quick-action-icon bg-info-subtle text-info">
                                <i class="fa-solid fa-clipboard-user"></i>
                            </div>
                            <div>
                                <span class="fw-bold d-block text-dark">Faire l'Appel</span>
                                <small class="text-muted">Marquer les absences du jour</small>
                            </div>
                        </a>
                    @endif

                    @if(!$hasQuickActions)
                        <div class="text-center py-4 text-muted">
                            <i class="fa-solid fa-circle-info fs-3 d-block mb-2 opacity-50"></i>
                            <p class="mb-0 small">Aucune action rapide disponible pour votre profil.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab State Persistence & Restoration
    const savedChildId = localStorage.getItem('parent_portal_active_child_id');
    const savedSubtab = localStorage.getItem('parent_portal_active_subtab') || 'info';

    function getActiveChildId() {
        const activeChildBtn = document.querySelector('.parent-child-tab.active');
        return activeChildBtn ? activeChildBtn.id.replace('v-pills-child-tab-', '') : null;
    }

    if (savedChildId) {
        const childTabBtn = document.getElementById('v-pills-child-tab-' + savedChildId);
        if (childTabBtn && !childTabBtn.classList.contains('active')) {
            bootstrap.Tab.getOrCreateInstance(childTabBtn).show();
        }
    }

    const currentChildId = getActiveChildId();
    if (currentChildId && savedSubtab) {
        const subTabBtn = document.getElementById('tab-' + savedSubtab + '-lnk-' + currentChildId);
        if (subTabBtn && !subTabBtn.classList.contains('active')) {
            bootstrap.Tab.getOrCreateInstance(subTabBtn).show();
        }
    }

    const tabsList = document.querySelectorAll('button[data-bs-toggle="pill"], button[data-bs-toggle="tab"]');
    tabsList.forEach(tabEl => {
        tabEl.addEventListener('shown.bs.tab', function (event) {
            const targetId = event.target.id;
            if (event.target.classList.contains('parent-child-tab')) {
                const childId = targetId.replace('v-pills-child-tab-', '');
                localStorage.setItem('parent_portal_active_child_id', childId);
                
                const activeCategory = localStorage.getItem('parent_portal_active_subtab') || 'info';
                const subTabBtn = document.getElementById('tab-' + activeCategory + '-lnk-' + childId);
                if (subTabBtn && !subTabBtn.classList.contains('active')) {
                    bootstrap.Tab.getOrCreateInstance(subTabBtn).show();
                }
            } else {
                const parts = targetId.split('-');
                if (parts.length >= 2) {
                    const category = parts[1];
                    localStorage.setItem('parent_portal_active_subtab', category);
                }
            }
        });
    });

    // Parent Child list instant search filter (accent-insensitive)
    const searchInput = document.getElementById('parent-child-search');
    const noResultMsg = document.getElementById('parent-no-child-found');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim();
            const tabButtons = document.querySelectorAll('.parent-child-tab');
            let visibleCount = 0;
            
            tabButtons.forEach(button => {
                const name = button.getAttribute('data-child-name').toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                if (name.includes(query)) {
                    button.style.setProperty('display', 'flex', 'important');
                    visibleCount++;
                } else {
                    button.style.setProperty('display', 'none', 'important');
                }
            });
            
            if (noResultMsg) {
                if (visibleCount === 0) {
                    noResultMsg.classList.remove('d-none');
                } else {
                    noResultMsg.classList.add('d-none');
                }
            }
        });
    }
});
</script>
@endsection
