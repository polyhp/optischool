@extends('layouts.app')

@section('title', 'Gestion des Bulletins')
@section('page-title', 'Gestion des Bulletins')

@section('content')
<div class="card premium-card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="bulletinsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-3 fw-bold" id="compilation-tab" data-bs-toggle="tab" data-bs-target="#compilation-panel" type="button" role="tab">
                    <i class="fa-solid fa-calculator me-2"></i>Compilation
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold {{ !($selectedClassId && count($bulletinData) > 0) ? 'disabled' : '' }}" id="palmares-tab" data-bs-toggle="tab" data-bs-target="#palmares-panel" type="button" role="tab" @if(!($selectedClassId && count($bulletinData) > 0)) disabled @endif>
                    <i class="fa-solid fa-list-ol me-2"></i>Palmarès & impression
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" type="button" onclick="window.location='{{ route('notes.index') }}'">
                    <i class="fa-solid fa-graduation-cap me-2"></i>Saisie des notes
                </button>
            </li>
        </ul>

        <div class="tab-content p-4">
            <div class="tab-pane fade show active" id="compilation-panel" role="tabpanel">
                <p class="text-secondary small mb-4">
                    Les moyennes et rangs sont calculés automatiquement. Chaque bulletin PDF inclut le logo et un QR code de vérification.
                </p>
                <form method="GET" action="{{ route('notes.bulletins') }}" class="row g-3 align-items-end">
                    <div class="col-12 col-md-5">
                        <label class="form-label small fw-bold text-secondary">Sélectionner la classe</label>
                        <select name="classe_id" class="form-select premium-input" required>
                            <option value="">— Sélectionner la classe —</option>
                            @foreach($classes as $cl)
                                <option value="{{ $cl->IdClasse }}" {{ (string) $selectedClassId === (string) $cl->IdClasse ? 'selected' : '' }}>
                                    {{ $cl->LibelleClasse }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label class="form-label small fw-bold text-secondary">Sélectionner la composition / type d'évaluation</label>
                        <select name="type_evaluation_id" class="form-select premium-input" required>
                            <option value="">— Type d'évaluation —</option>
                            @foreach($typesEvaluation as $typeEval)
                                <option value="{{ $typeEval->id_type_evaluation }}" {{ (string) $selectedTypeEvaluationId === (string) $typeEval->id_type_evaluation ? 'selected' : '' }}>
                                    {{ $typeEval->libelle_type_evaluation }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-2">
                            <i class="fa-solid fa-calculator me-2"></i>Compiler
                        </button>
                    </div>
                </form>
                @if($selectedClassId && count($bulletinData) === 0)
                    <div class="alert alert-warning text-center mt-4 mb-0">Aucune donnée de note pour cette classe.</div>
                @endif
            </div>

            <div class="tab-pane fade" id="palmares-panel" role="tabpanel">
@if($selectedClassId && count($bulletinData) > 0)
    @php
        $withNotesCount = 0;
        foreach ($bulletinData as $row) {
            if ($row['general_average'] !== null) {
                $withNotesCount++;
            }
        }
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Élèves compilés</div>
                    <div class="fs-3 fw-bold text-primary">{{ count($bulletinData) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Bulletins imprimables</div>
                    <div class="fs-3 fw-bold text-success">{{ $withNotesCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Classe</div>
                    <div class="fs-5 fw-bold text-dark">{{ $selectedClasse->LibelleClasse ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card premium-card border-0 shadow-sm mb-4">
        <div class="premium-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="fa-solid fa-list-ol me-2"></i>Palmarès & impression des bulletins</span>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if($withNotesCount > 0)
                    <a href="{{ route('notes.bulletins.download-all', ['classe_id' => $selectedClassId, 'type_evaluation_id' => $selectedTypeEvaluationId]) }}"
                       class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm">
                        <i class="fa-solid fa-print me-1"></i> Imprimer tous ({{ $withNotesCount }})
                    </a>
                @endif
                @if($ecole && $ecole->logo)
                    <img src="{{ asset('storage/' . $ecole->logo) }}" alt="Logo" class="rounded-circle border" style="width: 36px; height: 36px; object-fit: cover;">
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table premium-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Rang</th>
                            <th>Apprenant</th>
                            <th class="text-center">Matières notées</th>
                            <th class="text-center">Somme des moy.</th>
                            <th class="text-center">Moyenne</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bulletinData as $data)
                            @php
                                $calc = \App\Models\CalculMontant::where('IdInscription', $data['inscription']->IdInscription)->first();
                                if (!$calc) {
                                    $calc = \App\Models\CalculMontant::recalculate($data['inscription']->IdInscription);
                                }
                                $isPaid = $calc && (float) $calc->reste_total <= 0;
                                $hasNotes = $data['general_average'] !== null;
                            @endphp
                            <tr>
                                <td>
                                    @if($data['rank'] == 1)
                                        <span class="badge bg-warning text-dark rounded-pill px-3"><i class="fa-solid fa-trophy me-1"></i>1er</span>
                                    @elseif(is_numeric($data['rank']) && $data['rank'] <= 3)
                                        <span class="badge bg-light text-dark rounded-pill px-3">{{ $data['rank'] }}e</span>
                                    @else
                                        <span class="badge bg-light text-secondary rounded-pill px-3">{{ is_numeric($data['rank']) ? $data['rank'] . 'e' : $data['rank'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $data['student']->NomApprenant }} {{ $data['student']->PrenomApprenant }}</div>
                                    <small class="text-muted">Moyenne simple (sans coefficient)</small>
                                </td>
                                <td class="text-center font-monospace">{{ $data['total_coef'] }}</td>
                                <td class="text-center font-monospace">{{ number_format($data['total_weighted'], 2) }}</td>
                                <td class="text-center">
                                    <span class="fw-bold font-monospace fs-6 {{ $hasNotes ? 'text-primary' : 'text-muted' }}">
                                        {{ $hasNotes ? number_format($data['general_average'], 2) . ' / 20' : '—' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                                        @if($hasNotes)
                                            <a href="{{ route('notes.bulletin.preview', $data['inscription']->IdInscription) }}?print=1&type_evaluation_id={{ $selectedTypeEvaluationId }}"
                                               target="_blank"
                                               class="btn btn-sm btn-success rounded-pill px-3 fw-bold"
                                               title="Aperçu et impression du bulletin officiel">
                                                <i class="fa-solid fa-print me-1"></i> Imprimer
                                            </a>
                                            <a href="{{ route('notes.bulletin.download', $data['inscription']->IdInscription) }}?type_evaluation_id={{ $selectedTypeEvaluationId }}"
                                               class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold"
                                               title="Télécharger le bulletin en PDF">
                                                <i class="fa-solid fa-file-pdf me-1"></i> PDF
                                            </a>
                                            @if($isPaid)
                                                <form method="POST" action="{{ route('notes.bulletin.email', $data['inscription']->IdInscription) }}?type_evaluation_id={{ $selectedTypeEvaluationId }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                                        <i class="fa-solid fa-envelope me-1"></i> Email parent
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                                        disabled
                                                        title="Envoi parent bloqué : scolarité non soldée">
                                                    <i class="fa-solid fa-envelope me-1"></i> Email parent
                                                    <i class="fa-solid fa-lock ms-1 small"></i>
                                                </button>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">
                                                Notes insuffisantes
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-top bg-light rounded-bottom-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="small text-secondary">
                    <i class="fa-solid fa-qrcode me-1"></i>
                    Chaque PDF contient le logo de l'école et un QR code de vérification d'authenticité.
                    L'envoi aux parents est réservé aux élèves à jour de scolarité.
                </div>
                @if($withNotesCount > 0)
                    <a href="{{ route('notes.bulletins.download-all', ['classe_id' => $selectedClassId, 'type_evaluation_id' => $selectedTypeEvaluationId]) }}"
                       class="btn premium-btn btn-success px-4 py-2">
                        <i class="fa-solid fa-print me-2"></i>Imprimer tous les bulletins — ZIP ({{ $withNotesCount }})
                    </a>
                @else
                    <button type="button" class="btn btn-secondary px-4 py-2" disabled>
                        <i class="fa-solid fa-print me-2"></i>Aucun bulletin à imprimer
                    </button>
                @endif
            </div>
        </div>
    </div>
@else
    <div class="text-center py-5 text-muted">Compilez d'abord les bulletins depuis l'onglet Compilation.</div>
@endif
            </div>


        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if($selectedClassId && count($bulletinData) > 0)
        // Keep active tab state or show palmares by default
        const hash = window.location.hash;
        if (hash) {
            const tabEl = document.querySelector(`button[data-bs-target="${hash}"]`);
            if (tabEl) {
                bootstrap.Tab.getOrCreateInstance(tabEl).show();
            }
        } else {
            const palmaresTab = document.getElementById('palmares-tab');
            if (palmaresTab) bootstrap.Tab.getOrCreateInstance(palmaresTab).show();
        }
        
        // Listen to tab clicks to update hash in URL (so redirects work smoothly)
        document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn => {
            btn.addEventListener('shown.bs.tab', function(e) {
                window.location.hash = e.target.getAttribute('data-bs-target');
            });
        });
        @endif
    });
</script>
@endsection
