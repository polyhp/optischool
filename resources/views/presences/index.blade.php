@extends('layouts.app')

@slot('title', 'Gestion des Présences')

@section('page-title', 'Gestion des Présences')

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
    /* Force Choices.js dropdown to always open downwards (vers le bas) */
    .choices__list--dropdown,
    .choices__list--dropdown.is-active,
    .is-flipped .choices__list--dropdown {
        top: 100% !important;
        bottom: auto !important;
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

@section('content')
<div class="card premium-card border-0 shadow-sm">
    <div class="card-body p-0">
        <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="presencesTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-3 fw-bold" id="matin-tab" data-bs-toggle="tab" data-bs-target="#matin-panel" type="button" role="tab">
                    <i class="fa-solid fa-sun me-2 text-warning"></i>Appel du matin
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="soir-tab" data-bs-toggle="tab" data-bs-target="#soir-panel" type="button" role="tab">
                    <i class="fa-solid fa-moon me-2 text-primary"></i>Appel du soir
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats-panel" type="button" role="tab">
                    <i class="fa-solid fa-chart-pie me-2"></i>Statistiques
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" id="historique-tab" data-bs-toggle="tab" data-bs-target="#historique-panel" type="button" role="tab">
                    <i class="fa-solid fa-magnifying-glass me-2"></i>Historique
                </button>
            </li>
        </ul>

        <div class="tab-content p-4">
            <!-- Sélecteur commun date/classe -->
            <form id="presence-form" class="row g-3 align-items-end mb-4 p-3 filter-bar-premium">
                <input type="hidden" id="date" value="{{ date('Y-m-d') }}">
                <div class="col-12 col-md-9">
                    <label class="form-label small fw-bold text-secondary">Classe</label>
                    <select class="form-select premium-input" id="classeLIST" required>
                        <option value="">— Choisir la classe —</option>
                        @foreach($classes as $cl)
                            <option value="{{ $cl->IdClasse }}" {{ (isset($selectedClasseId) && $selectedClasseId == $cl->IdClasse) ? 'selected' : '' }}>{{ $cl->LibelleClasse }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button type="button" class="btn premium-btn premium-btn-primary w-100 py-2" id="load-apprenants">
                        <i class="fa-solid fa-arrows-spin me-2"></i>Charger la liste
                    </button>
                </div>
            </form>

            <!-- ONGLET MATIN -->
            <div class="tab-pane fade show active" id="matin-panel" role="tabpanel">
                <div class="alert alert-warning border-0 rounded-4 small mb-3">
                    <i class="fa-solid fa-sun me-2"></i>
                    Cochez les élèves <strong>présents le matin</strong>. Décochez et indiquez le motif pour les absents.
                </div>
                <div id="matin-sheet-container" class="d-none">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="mb-3 position-relative">
                                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>
                                <input type="text" class="form-control premium-input ps-5 search-student-table" data-target="matin-tbody" placeholder="Rechercher un apprenant par son nom ou son prénom...">
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Apprenant</th>
                                            <th class="text-center" style="width: 120px;">Présent</th>
                                            <th>Motif d'absence</th>
                                        </tr>
                                    </thead>
                                    <tbody id="matin-tbody"></tbody>
                                </table>
                            </div>
                            <div class="text-end mt-3">
                                <button type="button" class="btn premium-btn btn-success px-5 py-2" id="save-matin">
                                    <i class="fa-solid fa-circle-check me-2"></i>Enregistrer l'appel du matin
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            @include('presences.partials.stats-session-table', [
                                'session' => 'matin',
                                'prefix' => 'matin-live',
                                'counts' => $todayCounts['matin'] ?? ['M' => ['presents'=>0,'absents'=>0,'abandons'=>0], 'F' => ['presents'=>0,'absents'=>0,'abandons'=>0]]
                            ])
                        </div>
                    </div>
                </div>
                <div id="matin-empty" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-sun fs-2 mb-2 d-block text-warning opacity-50"></i>
                    Sélectionnez une classe et cliquez sur « Charger la liste »
                </div>
            </div>

            <!-- ONGLET SOIR -->
            <div class="tab-pane fade" id="soir-panel" role="tabpanel">
                <div class="alert alert-primary border-0 rounded-4 small mb-3">
                    <i class="fa-solid fa-moon me-2"></i>
                    Cochez les élèves <strong>présents le soir</strong>. Décochez et indiquez le motif pour les absents.
                </div>
                <div id="soir-sheet-container" class="d-none">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="mb-3 position-relative">
                                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>
                                <input type="text" class="form-control premium-input ps-5 search-student-table" data-target="soir-tbody" placeholder="Rechercher un apprenant par son nom ou son prénom...">
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Apprenant</th>
                                            <th class="text-center" style="width: 120px;">Présent</th>
                                            <th>Motif d'absence</th>
                                        </tr>
                                    </thead>
                                    <tbody id="soir-tbody"></tbody>
                                </table>
                            </div>
                            <div class="text-end mt-3">
                                <button type="button" class="btn premium-btn btn-success px-5 py-2" id="save-soir">
                                    <i class="fa-solid fa-circle-check me-2"></i>Enregistrer l'appel du soir
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            @include('presences.partials.stats-session-table', [
                                'session' => 'soir',
                                'prefix' => 'soir-live',
                                'counts' => $todayCounts['soir'] ?? ['M' => ['presents'=>0,'absents'=>0,'abandons'=>0], 'F' => ['presents'=>0,'absents'=>0,'abandons'=>0]]
                            ])
                        </div>
                    </div>
                </div>
                <div id="soir-empty" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-moon fs-2 mb-2 d-block text-primary opacity-50"></i>
                    Sélectionnez une classe et cliquez sur « Charger la liste »
                </div>
            </div>

            <!-- ONGLET STATISTIQUES -->
            <div class="tab-pane fade" id="stats-panel" role="tabpanel">
                <div class="row g-4 mb-3">
                    <div class="col-12">
                        <h6 class="fw-bold text-dark"><i class="fa-solid fa-calendar-day me-2 text-primary"></i>Aujourd'hui</h6>
                    </div>
                    <div class="col-md-6">
                        @include('presences.partials.stats-session-table', [
                            'session' => 'matin',
                            'prefix' => 'today-matin',
                            'counts' => $todayCounts['matin'] ?? ['M' => ['presents'=>0,'absents'=>0,'abandons'=>0], 'F' => ['presents'=>0,'absents'=>0,'abandons'=>0]]
                        ])
                    </div>
                    <div class="col-md-6">
                        @include('presences.partials.stats-session-table', [
                            'session' => 'soir',
                            'prefix' => 'today-soir',
                            'counts' => $todayCounts['soir'] ?? ['M' => ['presents'=>0,'absents'=>0,'abandons'=>0], 'F' => ['presents'=>0,'absents'=>0,'abandons'=>0]]
                        ])
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-12">
                        <h6 class="fw-bold text-dark"><i class="fa-solid fa-calendar-days me-2 text-primary"></i>Depuis la rentrée</h6>
                    </div>
                    <div class="col-md-6">
                        @include('presences.partials.stats-session-table', [
                            'session' => 'matin',
                            'prefix' => 'year-matin',
                            'counts' => $yearCounts['matin'] ?? ['M' => ['presents'=>0,'absents'=>0,'abandons'=>0], 'F' => ['presents'=>0,'absents'=>0,'abandons'=>0]]
                        ])
                    </div>
                    <div class="col-md-6">
                        @include('presences.partials.stats-session-table', [
                            'session' => 'soir',
                            'prefix' => 'year-soir',
                            'counts' => $yearCounts['soir'] ?? ['M' => ['presents'=>0,'absents'=>0,'abandons'=>0], 'F' => ['presents'=>0,'absents'=>0,'abandons'=>0]]
                        ])
                    </div>
                </div>
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-outline-primary px-4" id="refresh-stats-btn">
                        <i class="fa-solid fa-rotate me-2"></i>Actualiser les statistiques
                    </button>
                </div>
            </div>

            <!-- ONGLET HISTORIQUE -->
            <div class="tab-pane fade" id="historique-panel" role="tabpanel">
                <form action="{{ route('presences.index') }}" method="GET" class="row g-3 mb-4">
                    <input type="hidden" name="tab" value="historique">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-secondary">Apprenant</label>
                        <select name="std" id="search_std" class="form-select premium-input" required>
                            <option value="">Sélectionner un élève</option>
                            @foreach($allInscriptions as $ins)
                                <option value="{{ $ins->IdInscription }}" {{ request('std') == $ins->IdInscription ? 'selected' : '' }}>
                                    {{ $ins->apprenant->NomApprenant }} {{ $ins->apprenant->PrenomApprenant }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Date début</label>
                        <input type="date" name="date_debut" class="form-control premium-input" value="{{ request('date_debut') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Date fin</label>
                        <input type="date" name="date_fin" class="form-control premium-input" value="{{ request('date_fin') }}">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn premium-btn premium-btn-primary w-100"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </form>

                @if($studentStats)
                    <div class="p-4 border rounded-4 bg-light">
                        <h6 class="fw-bold text-center mb-3">{{ $studentStats->NomApprenant }} {{ $studentStats->PrenomApprenant }}</h6>
                        <div class="row text-center g-2 mb-3">
                            <div class="col-3"><div class="bg-white p-2 rounded border"><span class="small text-secondary d-block">P. Matin</span><span class="fw-bold text-success">{{ $studentStats->Presents_Matin }}</span></div></div>
                            <div class="col-3"><div class="bg-white p-2 rounded border"><span class="small text-secondary d-block">P. Soir</span><span class="fw-bold text-success">{{ $studentStats->Presents_Soir }}</span></div></div>
                            <div class="col-3"><div class="bg-white p-2 rounded border"><span class="small text-secondary d-block">A. Matin</span><span class="fw-bold text-danger">{{ $studentStats->Absents_Matin }}</span></div></div>
                            <div class="col-3"><div class="bg-white p-2 rounded border"><span class="small text-secondary d-block">A. Soir</span><span class="fw-bold text-danger">{{ $studentStats->Absents_Soir }}</span></div></div>
                        </div>
                        @php
                            $totalP = $studentStats->Presents_Matin + $studentStats->Presents_Soir;
                            $totalA = $studentStats->Absents_Matin + $studentStats->Absents_Soir;
                            $totalT = $totalP + $totalA;
                            $ratioP = $totalT > 0 ? round(($totalP / $totalT) * 100) : 0;
                            $ratioA = $totalT > 0 ? round(($totalA / $totalT) * 100) : 0;
                        @endphp
                        <div class="progress rounded-pill" style="height: 22px;">
                            <div class="progress-bar bg-success" style="width: {{ $ratioP }}%">{{ $ratioP }}% Prés.</div>
                            <div class="progress-bar bg-danger" style="width: {{ $ratioA }}%">{{ $ratioA }}% Abs.</div>
                        </div>
                        <p class="small text-muted text-center mt-2 mb-0">Total demi-journées : {{ $totalT }}</p>
                    </div>
                @elseif(request()->filled('std'))
                    <div class="alert alert-warning text-center">Aucun résultat pour cette période.</div>
                @else
                    <div class="text-center py-4 text-muted">Sélectionnez un apprenant pour consulter son historique.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let studentsState = {};
        let searchChoices = new Choices('#search_std', {
            searchEnabled: true,
            placeholder: true,
            position: 'bottom',
            searchResultLimit: 500,
            shouldSort: false
        });

        const STORAGE_KEY = 'opticlass_presences_tab';
        const tabMap = { matin: 'matin-tab', soir: 'soir-tab', stats: 'stats-tab', historique: 'historique-tab' };

        function activateTab(key) {
            const el = document.getElementById(tabMap[key]);
            if (el) bootstrap.Tab.getOrCreateInstance(el).show();
        }

        const urlTab = new URLSearchParams(window.location.search).get('tab');
        if (urlTab && tabMap[urlTab]) activateTab(urlTab);
        else {
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved && tabMap[saved]) activateTab(saved);
        }

        document.getElementById('presencesTabs')?.addEventListener('shown.bs.tab', e => {
            const key = Object.entries(tabMap).find(([, id]) => e.target.id === id)?.[0];
            if (key) localStorage.setItem(STORAGE_KEY, key);
        });

        function updateSessionStats(prefix, counts) {
            ['M', 'F'].forEach(s => {
                const key = s === 'M' ? 'boys' : 'girls';
                $(`#${prefix}-${key}-presents`).text(counts[s].presents);
                $(`#${prefix}-${key}-absents`).text(counts[s].absents);
                $(`#${prefix}-${key}-abandons`).text(counts[s].abandons);
            });
            $(`#${prefix}-total-presents`).text(counts.M.presents + counts.F.presents);
            $(`#${prefix}-total-absents`).text(counts.M.absents + counts.F.absents);
            $(`#${prefix}-total-abandons`).text(counts.M.abandons + counts.F.abandons);
        }

        function updateStatsDOM(today, year) {
            updateSessionStats('matin-live', today.matin);
            updateSessionStats('soir-live', today.soir);
            updateSessionStats('today-matin', today.matin);
            updateSessionStats('today-soir', today.soir);
            updateSessionStats('year-matin', year.matin);
            updateSessionStats('year-soir', year.soir);
        }

        function computeLiveStatsFromState(session) {
            const counts = { M: { presents: 0, absents: 0, abandons: 0 }, F: { presents: 0, absents: 0, abandons: 0 } };
            Object.values(studentsState).forEach(ins => {
                const sexe = ins.Sexe === 'F' ? 'F' : 'M';
                const present = session === 'matin' ? ins.matin == 1 : ins.soir == 1;
                if (present) counts[sexe].presents++;
                else counts[sexe].absents++;
            });
            return counts;
        }

        function renderTables() {
            let matinHtml = '', soirHtml = '';
            Object.values(studentsState).forEach(ins => {
                const matChecked = ins.matin == 1 ? 'checked' : '';
                const soirChecked = ins.soir == 1 ? 'checked' : '';
                const matDisabled = ins.matin == 1 ? 'disabled' : '';
                const soirDisabled = ins.soir == 1 ? 'disabled' : '';

                matinHtml += `<tr data-id="${ins.IdInscription}">
                    <td class="fw-semibold">${ins.Nom} ${ins.Prenom}</td>
                    <td class="text-center"><div class="form-check form-switch d-inline-block"><input class="form-check-input check-matin" type="checkbox" ${matChecked}></div></td>
                    <td><input type="text" class="form-control form-control-sm motif-matin" value="${ins.motif_matin || ''}" placeholder="Raison..." ${matDisabled}></td>
                </tr>`;

                soirHtml += `<tr data-id="${ins.IdInscription}">
                    <td class="fw-semibold">${ins.Nom} ${ins.Prenom}</td>
                    <td class="text-center"><div class="form-check form-switch d-inline-block"><input class="form-check-input check-soir" type="checkbox" ${soirChecked}></div></td>
                    <td><input type="text" class="form-control form-control-sm motif-soir" value="${ins.motif_soir || ''}" placeholder="Raison..." ${soirDisabled}></td>
                </tr>`;
            });

            $('#matin-tbody').html(matinHtml || '<tr><td colspan="3" class="text-center text-muted py-4">Aucun apprenant</td></tr>');
            $('#soir-tbody').html(soirHtml || '<tr><td colspan="3" class="text-center text-muted py-4">Aucun apprenant</td></tr>');
            $('#matin-sheet-container, #soir-sheet-container').removeClass('d-none');
            $('#matin-empty, #soir-empty').addClass('d-none');
            updateSessionStats('matin-live', computeLiveStatsFromState('matin'));
            updateSessionStats('soir-live', computeLiveStatsFromState('soir'));
        }

        function syncStateFromDOM() {
            $('#matin-tbody tr[data-id]').each(function() {
                const id = $(this).data('id');
                if (studentsState[id]) {
                    studentsState[id].matin = $(this).find('.check-matin').is(':checked') ? 1 : 0;
                    studentsState[id].motif_matin = $(this).find('.motif-matin').val() || '';
                }
            });
            $('#soir-tbody tr[data-id]').each(function() {
                const id = $(this).data('id');
                if (studentsState[id]) {
                    studentsState[id].soir = $(this).find('.check-soir').is(':checked') ? 1 : 0;
                    studentsState[id].motif_soir = $(this).find('.motif-soir').val() || '';
                }
            });
        }

        $('#load-apprenants').on('click', function() {
            const date = $('#date').val();
            const classeId = $('#classeLIST').val();
            if (!classeId) { alert('Veuillez sélectionner une classe.'); return; }

            $.post("{{ route('presences.load-students') }}", { _token: "{{ csrf_token() }}", date, classe_id: classeId })
                .done(function(response) {
                    studentsState = {};
                    response.students.forEach(ins => { studentsState[ins.IdInscription] = ins; });
                    renderTables();
                    updateStatsDOM(response.todayCounts, response.yearCounts);

                    searchChoices.clearStore();
                    searchChoices.setChoices([
                        { value: '', label: 'Sélectionner un élève', placeholder: true },
                        ...response.students.map(ins => ({ value: ins.IdInscription, label: ins.Nom + ' ' + ins.Prenom }))
                    ], 'value', 'label', true);
                    $('.search-student-table').val('');
                })
                .fail(() => alert('Erreur lors du chargement.'));
        });

        $(document).on('change', '.check-matin', function() {
            $(this).closest('tr').find('.motif-matin').prop('disabled', $(this).is(':checked'));
            updateSessionStats('matin-live', computeLiveStatsFromState('matin'));
        });
        $(document).on('change', '.check-soir', function() {
            $(this).closest('tr').find('.motif-soir').prop('disabled', $(this).is(':checked'));
            updateSessionStats('soir-live', computeLiveStatsFromState('soir'));
        });

        function savePresence() {
            syncStateFromDOM();
            const apprenantsData = {};
            Object.values(studentsState).forEach(ins => {
                apprenantsData[ins.IdInscription] = {
                    presence_matin: ins.matin == 1,
                    motif_matin: ins.motif_matin || '',
                    presence_soir: ins.soir == 1,
                    motif_soir: ins.motif_soir || ''
                };
            });

            $.post("{{ route('presences.store') }}", {
                _token: "{{ csrf_token() }}",
                date: $('#date').val(),
                classe_id: $('#classeLIST').val(),
                apprenants: apprenantsData
            }).done(r => {
                if (r.success) {
                    alert('Appel enregistré avec succès !');
                    $('#load-apprenants').trigger('click');
                }
            }).fail(() => alert('Erreur lors de la sauvegarde.'));
        }

        $('#save-matin, #save-soir').on('click', savePresence);
        $('#refresh-stats-btn').on('click', () => $('#load-apprenants').trigger('click'));

        // Client-side search filtering
        $(document).on('input', '.search-student-table', function() {
            const query = $(this).val().toLowerCase().trim();
            const targetId = $(this).data('target');
            $(`#${targetId} tr`).each(function() {
                const name = $(this).find('td:first-child').text().toLowerCase();
                if (name.includes(query)) {
                    $(this).removeClass('d-none');
                } else {
                    $(this).addClass('d-none');
                }
            });
        });

        if ($('#classeLIST').val()) $('#load-apprenants').trigger('click');
    });
</script>
@endsection
