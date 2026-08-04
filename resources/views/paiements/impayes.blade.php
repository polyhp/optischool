@extends('layouts.app')

@slot('title', 'Suivi des Impayés')

@section('styles')
<style>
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

@section('page-title', 'Suivi des Impayés')

@section('content')
<div class="card premium-card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="impayesTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-3 fw-bold" id="liste-tab" data-bs-toggle="tab" data-bs-target="#liste-panel" type="button" role="tab">
                    <i class="fa-solid fa-table-list me-2"></i>Liste détaillée
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="rapport-tab" data-bs-toggle="tab" data-bs-target="#rapport-panel" type="button" role="tab">
                    <i class="fa-solid fa-chart-pie me-2"></i>Rapports globaux
                </button>
            </li>
        </ul>

        <div class="tab-content p-4" id="impayesTabsContent">
            <!-- Filtres communs -->
            <form method="GET" action="{{ route('paiements.impayes') }}" class="row g-3 mb-4 align-items-end filter-bar-premium" id="impayesFilterForm">
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold text-secondary"><i class="fa-solid fa-users me-1"></i> Classe</label>
                    <select name="selected_class" class="form-select premium-input" id="filterClass">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $cl)
                            <option value="{{ $cl->IdClasse }}" {{ $selectedClass == $cl->IdClasse ? 'selected' : '' }}>
                                {{ $cl->LibelleClasse }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold text-secondary"><i class="fa-solid fa-user-graduate me-1"></i> Apprenant</label>
                    <select name="selected_student" class="form-select premium-input" id="filterStudent">
                        <option value="">Tous les apprenants</option>
                        @foreach($apprenantsList as $appr)
                            <option value="{{ $appr->IdInscription }}" {{ $selectedStudent == $appr->IdInscription ? 'selected' : '' }}>
                                {{ $appr->apprenant->NomApprenant }} {{ $appr->apprenant->PrenomApprenant }} — {{ $appr->classe->LibelleClasse }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label small fw-bold text-secondary"><i class="fa-solid fa-coins me-1"></i> Montant min. dû</label>
                    <input type="number" name="min_montant" class="form-control premium-input" min="0" step="1" placeholder="Ex: 50000" value="{{ $minMontant }}">
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn premium-btn premium-btn-primary flex-grow-1 py-2">
                        <i class="fa-solid fa-magnifying-glass me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('paiements.index') }}" class="btn btn-outline-secondary py-2" title="Retour aux paiements">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                </div>
            </form>

            <div class="alert alert-info border-0 rounded-4 small mb-4">
                <i class="fa-solid fa-circle-info me-2"></i>
                Situation actualisée au <strong>{{ date('d/m/Y') }}</strong>.
                Le montant dû correspond à ce que chaque apprenant doit aujourd'hui (tranches échues non soldées).
            </div>

            <!-- Onglet Liste -->
            <div class="tab-pane fade show active" id="liste-panel" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>
                        {{ $report['nb_impayes'] }} apprenant(s) — Total dû : <span class="text-danger font-monospace">{{ number_format($report['total_global'], 0, '.', ' ') }} FCFA</span>
                    </h6>
                    <a href="{{ route('paiements.impayes.pdf', array_merge(request()->query(), ['type' => 'liste'])) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">
                        <i class="fa-solid fa-file-pdf me-1"></i>Télécharger PDF
                    </a>
                </div>

                @if(count($report['lignes']) > 0)
                    <div class="table-responsive">
                        <table class="table premium-table align-middle" id="impayesTable">
                            <thead>
                                <tr>
                                    <th>Apprenant</th>
                                    <th>Classe</th>
                                    <th class="text-end">Total payé</th>
                                    <th class="text-end text-danger">Montant dû</th>
                                    @foreach($report['tranche_headers'] as $header)
                                        <th class="text-end small">{{ $header['label'] }}</th>
                                    @endforeach
                                    <th class="text-end text-danger fw-bold">Reste total</th>
                                    <th>Moratoire</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($report['lignes'] as $ligne)
                                    <tr class="student-impaye-row" style="cursor: pointer;" data-id="{{ $ligne['id_inscription'] }}" title="Cliquer pour voir les paiements">
                                        <td class="fw-bold text-primary">{{ $ligne['nom'] }} {{ $ligne['prenom'] }}</td>
                                        <td><span class="badge bg-primary-subtle text-primary rounded-pill px-2">{{ $ligne['classe'] }}</span></td>
                                        <td class="text-end font-monospace text-success">{{ number_format($ligne['total_paye'], 0, '.', ' ') }} F</td>
                                        <td class="text-end font-monospace text-danger fw-bold">{{ number_format($ligne['montant_du'], 0, '.', ' ') }} F</td>
                                        @foreach($report['tranche_headers'] as $header)
                                            @php $reste = $ligne['restes_par_tranche'][$header['index']] ?? null; @endphp
                                            <td class="text-end font-monospace small">
                                                @if($reste === null)
                                                    <span class="text-muted">—</span>
                                                @elseif($reste > 0)
                                                    <span class="text-danger">{{ number_format($reste, 0, '.', ' ') }} F</span>
                                                @else
                                                    <span class="text-success">0 F</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        <td class="text-end font-monospace text-danger fw-bold fs-6">{{ number_format($ligne['reste_total'], 0, '.', ' ') }} F</td>
                                        <td>
                                            @if($ligne['moratoire'])
                                                <span class="badge bg-warning text-dark rounded-pill px-2" title="Jusqu'au {{ date('d/m/Y', strtotime($ligne['moratoire_date'])) }}">
                                                    <i class="fa-solid fa-clock me-1"></i>Moratoire
                                                </span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-face-smile fs-1 mb-2 d-block text-success"></i>
                        Aucun impayé trouvé avec ces critères.
                    </div>
                @endif
            </div>

            <!-- Onglet Rapports -->
            <div class="tab-pane fade" id="rapport-panel" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-chart-column me-2"></i>Synthèse par classe</h6>
                    <a href="{{ route('paiements.impayes.pdf', array_merge(request()->query(), ['type' => 'rapport'])) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                        <i class="fa-solid fa-file-pdf me-1"></i>Télécharger rapport PDF
                    </a>
                </div>

                @if(count($report['rapports_par_classe']) > 0)
                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="text-secondary small">Apprenants en retard</div>
                                    <div class="fs-2 fw-bold text-danger">{{ $report['nb_impayes'] }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="text-secondary small">Classes concernées</div>
                                    <div class="fs-2 fw-bold text-primary">{{ count($report['rapports_par_classe']) }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100 bg-danger-subtle">
                                <div class="card-body text-center">
                                    <div class="text-secondary small">Total global dû</div>
                                    <div class="fs-4 fw-bold text-danger font-monospace">{{ number_format($report['total_global'], 0, '.', ' ') }} F</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table premium-table align-middle">
                            <thead>
                                <tr>
                                    <th>Classe</th>
                                    <th class="text-end">Nb apprenants</th>
                                    <th class="text-end">Total payé (scolarité)</th>
                                    <th class="text-end text-danger">Total dû</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($report['rapports_par_classe'] as $classe)
                                    <tr>
                                        <td class="fw-bold">{{ $classe['classe'] }}</td>
                                        <td class="text-end font-monospace">{{ $classe['nb_apprenants'] }}</td>
                                        <td class="text-end font-monospace text-success">{{ number_format($classe['total_paye'], 0, '.', ' ') }} F</td>
                                        <td class="text-end font-monospace text-danger fw-bold">{{ number_format($classe['total_du'], 0, '.', ' ') }} F</td>
                                    </tr>
                                @endforeach
                                <tr class="table-danger fw-bold">
                                    <td>TOTAL GLOBAL</td>
                                    <td class="text-end">{{ $report['nb_impayes'] }}</td>
                                    <td></td>
                                    <td class="text-end font-monospace">{{ number_format($report['total_global'], 0, '.', ' ') }} FCFA</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-chart-pie fs-1 mb-2 d-block text-success"></i>
                        Aucune donnée à afficher pour le rapport.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('modals')
<div class="modal fade" id="studentPaymentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-gradient bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-receipt me-2"></i>Historique des paiements</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="studentPaymentsLoader" class="text-center py-4 d-none">
                    <div class="spinner-border text-primary"></div>
                </div>
                <div id="studentPaymentsContent">
                    <div class="p-3 rounded-4 bg-light mb-3">
                        <strong id="modalStudentName" class="d-block text-dark"></strong>
                        <span id="modalStudentClasse" class="small text-muted"></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th class="text-end">Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody id="modalPaymentsBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endpush
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const STORAGE_KEY = 'opticlass_impayes_tab';
        const tabMap = { liste: 'liste-tab', rapport: 'rapport-tab' };

        function activateTab(tabKey) {
            const tabId = tabMap[tabKey];
            if (!tabId) return false;
            const tabEl = document.getElementById(tabId);
            if (!tabEl) return false;
            bootstrap.Tab.getOrCreateInstance(tabEl).show();
            localStorage.setItem(STORAGE_KEY, tabKey);
            return true;
        }

        const savedTab = localStorage.getItem(STORAGE_KEY);
        if (savedTab) activateTab(savedTab);

        document.getElementById('impayesTabs')?.addEventListener('shown.bs.tab', function (event) {
            const tabKey = Object.entries(tabMap).find(([, id]) => event.target.id === id)?.[0];
            if (tabKey) localStorage.setItem(STORAGE_KEY, tabKey);
        });

        new Choices('#filterStudent', {
            searchEnabled: true,
            placeholder: true,
            placeholderValue: 'Tous les apprenants',
            noResultsText: 'Aucun apprenant trouvé',
            searchResultLimit: 500,
            shouldSort: false,
            position: 'bottom'
        });

        const modal = document.getElementById('studentPaymentsModal');
        const modalInstance = modal ? bootstrap.Modal.getOrCreateInstance(modal) : null;

        document.querySelectorAll('.student-impaye-row').forEach(row => {
            row.addEventListener('click', function () {
                const id = this.dataset.id;
                if (!id || !modalInstance) return;

                document.getElementById('studentPaymentsLoader').classList.remove('d-none');
                document.getElementById('studentPaymentsContent').classList.add('d-none');
                modalInstance.show();

                fetch(`{{ url('/paiements/impayes/apprenant') }}/${id}/paiements`)
                    .then(r => r.json())
                    .then(data => {
                        document.getElementById('modalStudentName').textContent = data.student.nom + ' ' + data.student.prenom;
                        document.getElementById('modalStudentClasse').textContent = data.student.classe;

                        let html = '';
                        if (data.paiements.length === 0) {
                            html = '<tr><td colspan="4" class="text-center text-muted py-3">Aucun paiement enregistré</td></tr>';
                        } else {
                            data.paiements.forEach(p => {
                                html += `<tr>
                                    <td class="font-monospace">${p.date_formatted}</td>
                                    <td><span class="badge bg-secondary-subtle text-secondary">${p.type}</span></td>
                                    <td class="text-end font-monospace fw-bold ${p.annule ? 'text-muted text-decoration-line-through' : 'text-primary'}">${p.montant_formatted}</td>
                                    <td>${p.annule ? '<span class="badge bg-danger-subtle text-danger">Annulé</span>' : '<span class="badge bg-success-subtle text-success">Valide</span>'}</td>
                                </tr>`;
                            });
                        }
                        document.getElementById('modalPaymentsBody').innerHTML = html;
                        document.getElementById('studentPaymentsLoader').classList.add('d-none');
                        document.getElementById('studentPaymentsContent').classList.remove('d-none');
                    })
                    .catch(() => {
                        alert('Erreur lors du chargement des paiements.');
                        modalInstance.hide();
                    });
            });
        });
    });
</script>
@endsection
