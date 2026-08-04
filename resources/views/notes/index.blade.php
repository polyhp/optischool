@extends('layouts.app')

@slot('title', 'Saisie des Notes')

@section('page-title', 'Saisie des Notes')

@section('content')

<div class="card premium-card border-0 shadow-sm">
    <div class="card-body p-0">
        <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="notesTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ !in_array(request('tab'), ['decisions', 'annual_results']) ? 'active' : '' }} py-3 fw-bold" id="saisie-tab" data-bs-toggle="tab" data-bs-target="#saisie-panel" type="button" role="tab">
                    <i class="fa-solid fa-pen-to-square me-2"></i>Saisie des notes
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ request('tab') === 'decisions' ? 'active' : '' }} py-3 fw-bold" id="decisions-tab" data-bs-toggle="tab" data-bs-target="#decisions-panel" type="button" role="tab">
                    <i class="fa-solid fa-comment-dots me-2"></i>Suivi & Avis (Par Comp.)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ request('tab') === 'annual_results' ? 'active' : '' }} py-3 fw-bold" id="annual-results-tab" data-bs-toggle="tab" data-bs-target="#annual-results-panel" type="button" role="tab">
                    <i class="fa-solid fa-graduation-cap me-2"></i>Résultats de Fin d'Année
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 fw-bold" type="button" onclick="window.location='{{ route('notes.bulletins') }}'">
                    <i class="fa-solid fa-file-invoice me-2"></i>Bulletins
                </button>
            </li>
        </ul>
        <div class="tab-content p-4">
            <div class="tab-pane fade {{ !in_array(request('tab'), ['decisions', 'annual_results']) ? 'show active' : '' }}" id="saisie-panel" role="tabpanel">
                <form id="notes-form" action="{{ route('notes.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-secondary">Classe</label>
                            @if(count($classes) === 1)
                                @php $singleClasse = $classes->first(); @endphp
                                <input type="text" class="form-control premium-input bg-light" value="{{ $singleClasse->LibelleClasse }}" readonly>
                                <input type="hidden" id="classe" name="classe" value="{{ $singleClasse->IdClasse }}">
                            @else
                                <select id="classe" name="classe" class="form-select premium-input" required>
                                    <option value="">— Sélectionner la classe —</option>
                                    @foreach($classes as $cl)
                                        <option value="{{ $cl->IdClasse }}">{{ $cl->LibelleClasse }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-secondary">Type d'évaluation</label>
                            <select id="type_evaluation" name="type_evaluation" class="form-select premium-input" required disabled>
                                <option value="">— Choisir l'évaluation —</option>
                                @foreach($typesEvaluation as $type)
                                    <option value="{{ $type->id_type_evaluation }}" data-cycles="{{ $type->cycles }}">{{ $type->libelle_type_evaluation }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-secondary">Leçon / Matière</label>
                            <select id="lecon" name="lecon" class="form-select premium-input" required disabled>
                                <option value="">— Choisir la matière —</option>
                            </select>
                        </div>
                    </div>

                    <div id="loader" class="text-center py-5 d-none">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="text-muted mt-2">Chargement de la liste des apprenants...</p>
                    </div>

                    <div id="inscriptions-list-container" class="d-none">
                        <hr class="my-4">
                        <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-users me-2"></i>Liste des élèves & notes (sur 20)</h6>
                        <div class="row g-3" id="inscriptions-list"></div>
                        <div class="text-end mt-4">
                            <button type="submit" class="btn premium-btn premium-btn-primary px-5 py-2">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Sauvegarder les notes
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="tab-pane fade {{ request('tab') === 'decisions' ? 'show active' : '' }}" id="decisions-panel" role="tabpanel">
                <form method="GET" action="{{ route('notes.index') }}" class="row g-3 align-items-end mb-4">
                    <input type="hidden" name="tab" value="decisions">
                    <div class="col-12 col-md-5">
                        <label class="form-label small fw-bold text-secondary">Classe</label>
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
                        <label class="form-label small fw-bold text-secondary">Composition / Évaluation</label>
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
                            <i class="fa-solid fa-arrows-rotate me-2"></i>Charger
                        </button>
                    </div>
                </form>

                @if($selectedClassId && count($bulletinData) > 0)
                    <form method="POST" action="{{ route('notes.bulletins.save-decisions') }}">
                        @csrf
                        <input type="hidden" name="type_evaluation_id" value="{{ $selectedTypeEvaluationId }}">
                        <div class="card premium-card border shadow-sm mb-4">
                            <div class="premium-card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <span><i class="fa-solid fa-list-check me-2"></i>Suivi académique, Avis & Décisions de l'enseignant</span>
                                <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold">{{ $selectedClasse->LibelleClasse ?? '—' }}</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table premium-table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Apprenant</th>
                                                <th>Statut</th>
                                                <th class="text-center">Moyenne</th>
                                                <th class="text-center">Avis de l'Enseignant</th>
                                                <th>Appréciation / Commentaire</th>
                                                <th class="text-center">Signature Parent</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($bulletinData as $index => $data)
                                                @php
                                                    $bm = $data['bulletin_model'] ?? null;
                                                    $appr = $data['inscription']->apprenant;
                                                    $statut = $data['inscription']->Statut;
                                                    $average = $data['general_average'];

                                                    // Calculate automatic suggested Avis based on grade average
                                                    $autoAvis = '';
                                                    if ($average !== null) {
                                                        if ($average < 8) $autoAvis = 'Insuffisant';
                                                        elseif ($average < 10) $autoAvis = 'Faible';
                                                        elseif ($average < 12) $autoAvis = 'Passable';
                                                        elseif ($average < 14) $autoAvis = 'Assez Bien';
                                                        elseif ($average < 16) $autoAvis = 'Bien';
                                                        elseif ($average < 18) $autoAvis = 'Très Bien';
                                                        else $autoAvis = 'Excellent';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold text-dark">{{ $appr->NomApprenant }} {{ $appr->PrenomApprenant }}</div>
                                                        <input type="hidden" name="decisions[{{ $index }}][id_inscription]" value="{{ $data['inscription']->IdInscription }}">
                                                    </td>
                                                    <td>
                                                        @if($statut === 'ancien')
                                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1"><i class="fa-solid fa-redo me-1"></i>Redoublant</span>
                                                        @else
                                                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1"><i class="fa-solid fa-user-plus me-1"></i>Admission</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center font-monospace fw-bold text-primary">
                                                        {{ $average !== null ? number_format($average, 2) . ' / 20' : '—' }}
                                                    </td>
                                                    <td class="text-center">
                                                        <select name="decisions[{{ $index }}][avis_enseignant]" class="form-select form-select-sm premium-input" style="min-width: 130px;">
                                                            <option value="">-- Choisir --</option>
                                                            @foreach(['Insuffisant', 'Faible', 'Passable', 'Assez Bien', 'Bien', 'Très Bien', 'Excellent'] as $avisOption)
                                                                <option value="{{ $avisOption }}" 
                                                                    {{ ($bm && $bm->avis_enseignant) ? ($bm->avis_enseignant === $avisOption ? 'selected' : '') : ($autoAvis === $avisOption ? 'selected' : '') }}>
                                                                    {{ $avisOption }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="decisions[{{ $index }}][appreciation_enseignant]" class="form-control form-control-sm premium-input" value="{{ $bm ? $bm->appreciation_enseignant : '' }}" placeholder="Commentaire libre...">
                                                    </td>

                                                    <td class="text-center">
                                                        @if($bm && $bm->parent_signed)
                                                            <span class="badge bg-success text-white px-2 py-1 rounded-pill" title="Signé le {{ date('d/m/Y H:i', strtotime($bm->parent_signed_at)) }}">
                                                                <i class="fa-solid fa-signature me-1"></i> Signé
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded-pill">
                                                                <i class="fa-solid fa-clock me-1"></i> En attente
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3 bg-light text-end rounded-bottom-4">
                                    <button type="submit" class="btn premium-btn premium-btn-primary px-4 py-2">
                                        <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer les Avis & Décisions
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                @elseif($selectedClassId)
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-circle-exclamation fs-3 d-block mb-2 text-warning"></i>
                        Aucun bulletin compilé n'a été trouvé pour cette sélection. Veuillez d'abord compiler les bulletins.
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-filter fs-3 d-block mb-2 text-secondary"></i>
                        Sélectionnez une classe et un type d'évaluation pour charger les élèves et gérer leurs avis.
                    </div>
                @endif
            </div>

            <!-- TAB 3: ANNUAL RESULTS PANEL -->
            <div class="tab-pane fade {{ request('tab') === 'annual_results' ? 'show active' : '' }}" id="annual-results-panel" role="tabpanel">
                <form method="GET" action="{{ route('notes.index') }}" class="row g-3 align-items-end mb-4">
                    <input type="hidden" name="tab" value="annual_results">
                    <div class="col-12 col-md-10">
                        <label class="form-label small fw-bold text-secondary">Classe</label>
                        <select name="classe_id" class="form-select premium-input" required>
                            <option value="">— Sélectionner la classe —</option>
                            @foreach($classes as $cl)
                                <option value="{{ $cl->IdClasse }}" {{ (string) $selectedClassId === (string) $cl->IdClasse ? 'selected' : '' }}>
                                    {{ $cl->LibelleClasse }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-2">
                            <i class="fa-solid fa-arrows-rotate me-2"></i>Charger
                        </button>
                    </div>
                </form>

                @if($selectedClassId && count($annualData) > 0)
                    <form method="POST" action="{{ route('notes.save-annual-decisions') }}">
                        @csrf
                        <input type="hidden" name="classe_id" value="{{ $selectedClassId }}">
                        <div class="card premium-card border shadow-sm mb-4">
                            <div class="premium-card-header bg-gradient bg-primary text-white d-flex justify-content-between align-items-center">
                                <span><i class="fa-solid fa-graduation-cap me-2"></i>Décisions de Fin d'Année</span>
                                <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold">{{ $selectedClasse->LibelleClasse ?? '—' }}</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table premium-table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Apprenant</th>
                                                <th>Statut actuel</th>
                                                <th class="text-center">Compositions Réussies (Moy >= 10)</th>
                                                <th class="text-center">Décision Annuelle</th>
                                                <th>Commentaire de Fin d'Année</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($annualData as $index => $row)
                                                @php
                                                    $ins = $row['inscription'];
                                                    $appr = $ins->apprenant;
                                                    $total = $row['total_compositions'];
                                                    $passed = $row['passed_compositions'];
                                                    $decision = $row['decision_annuelle'];
                                                    $comment = $row['commentaire_annuel'];
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold text-dark">{{ $appr->NomApprenant }} {{ $appr->PrenomApprenant }}</div>
                                                        <input type="hidden" name="decisions[{{ $index }}][id_inscription]" value="{{ $ins->IdInscription }}">
                                                    </td>
                                                    <td>
                                                        @if($ins->Statut === 'ancien')
                                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1"><i class="fa-solid fa-redo me-1"></i>Redoublant</span>
                                                        @else
                                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1"><i class="fa-solid fa-user-plus me-1"></i>Nouveau</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center fw-bold">
                                                        <span class="badge bg-{{ $passed >= ($total / 2) && $total > 0 ? 'success' : 'danger' }} bg-opacity-10 text-{{ $passed >= ($total / 2) && $total > 0 ? 'success' : 'danger' }} px-3 py-2 rounded-pill">
                                                            {{ $passed }} / {{ $total }} réussi(es)
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <select name="decisions[{{ $index }}][decision_annuelle]" class="form-select form-select-sm premium-input" style="min-width: 140px;">
                                                            <option value="">-- Décider --</option>
                                                            <option value="Admis" {{ $decision === 'Admis' ? 'selected' : '' }}>Admis</option>
                                                            <option value="Redouble" {{ $decision === 'Redouble' ? 'selected' : '' }}>Redouble</option>
                                                            <option value="Exclu" {{ $decision === 'Exclu' ? 'selected' : '' }}>Exclu</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="decisions[{{ $index }}][commentaire_annuel]" class="form-control form-control-sm premium-input" value="{{ $comment }}" placeholder="Observation annuelle...">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3 bg-light text-end rounded-bottom-4">
                                    <button type="submit" class="btn premium-btn premium-btn-primary px-4 py-2">
                                        <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer les Décisions
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                @elseif($selectedClassId)
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-circle-exclamation fs-3 d-block mb-2 text-warning"></i>
                        Aucun élève trouvé pour cette classe.
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-filter fs-3 d-block mb-2 text-secondary"></i>
                        Sélectionnez une classe pour charger les résultats de fin d'année.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let currentCycleId = null;

        $('#classe').on('change', function() {
            let classId = $(this).val();
            if (!classId) {
                $('#type_evaluation').prop('disabled', true).val('');
                $('#lecon').prop('disabled', true).html('<option value="">-- Choisir la matière --</option>');
                $('#inscriptions-list-container').addClass('d-none');
                return;
            }

            $('#loader').removeClass('d-none');
            $('#inscriptions-list-container').addClass('d-none');

            $.ajax({
                url: "{{ route('notes.load-details') }}",
                method: "POST",
                data: { _token: "{{ csrf_token() }}", classe_id: classId },
                success: function(response) {
                    $('#loader').addClass('d-none');
                    currentCycleId = response.cycle_id;

                    let studentsHtml = '';
                    if (response.inscriptions.length === 0) {
                        studentsHtml = '<div class="col-12 text-center text-muted py-4">Aucun élève inscrit dans cette classe.</div>';
                        $('#inscriptions-list-container').removeClass('d-none');
                    } else {
                        response.inscriptions.forEach(ins => {
                            studentsHtml += `
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="card border-0 shadow-sm p-3 rounded-4 bg-light">
                                        <label class="form-label fw-bold text-dark mb-2" for="note_${ins.IdInscription}">${ins.Nom} ${ins.Prenom}</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" min="0" max="20" name="note[${ins.IdInscription}]" class="form-control premium-input note-input" id="note_${ins.IdInscription}" placeholder="Saisir note...">
                                            <span class="input-group-text bg-white">/ 20</span>
                                        </div>
                                    </div>
                                </div>`;
                        });
                        $('#inscriptions-list-container').removeClass('d-none');
                    }
                    $('#inscriptions-list').html(studentsHtml);

                    let lessonsHtml = '<option value="">-- Choisir la matière --</option>';
                    response.lecons.forEach(lec => {
                        lessonsHtml += `<option value="${lec.id_lecon}">${lec.Libelle}</option>`;
                    });
                    $('#lecon').html(lessonsHtml).prop('disabled', false);

                    $('#type_evaluation').prop('disabled', false).val('');
                    $('#type_evaluation option').each(function() {
                        let cyclesStr = $(this).data('cycles');
                        if (cyclesStr) {
                            let cycles = cyclesStr.toString().split('-');
                            $(this).toggle(cycles.includes(currentCycleId.toString()));
                        }
                    });
                },
                error: function() {
                    $('#loader').addClass('d-none');
                    alert('Erreur lors du chargement des informations.');
                }
            });
        });

        function fetchExistingNotes() {
            let classId = $('#classe').val();
            let typeId = $('#type_evaluation').val();
            let leconId = $('#lecon').val();
            if (classId && typeId && leconId) {
                $.ajax({
                    url: "{{ route('notes.check-existing') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        classe_id: classId,
                        type_evaluation_id: typeId,
                        lecon_id: leconId
                    },
                    success: function(response) {
                        $('.note-input').val('');
                        Object.keys(response.notes).forEach(insId => {
                            $(`#note_${insId}`).val(response.notes[insId]);
                        });
                    }
                });
            }
        }

        $('#type_evaluation, #lecon').on('change', fetchExistingNotes);

        // Auto-trigger change if value is set (e.g. single class for teacher)
        if ($('#classe').val()) {
            $('#classe').trigger('change');
        }
    });
</script>
@endsection
