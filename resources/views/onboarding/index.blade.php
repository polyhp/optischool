@extends('layouts.app')

@section('title', 'Configuration initiale')
@section('page-title', 'Configuration de l\'établissement')

@section('styles')
    <style>
        .onboarding-stepper {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .onboarding-step {
            flex: 1;
            min-width: 140px;
            text-align: center;
            padding: 1.25rem .75rem;
            border-radius: 16px;
            background: #f8fafc;
            color: #64748b;
            font-size: .85rem;
            font-weight: 600;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .onboarding-step.active {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: #fff;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
        }

        .onboarding-step.done {
            background: #e8f5e9;
            color: #2e7d32;
            border-color: #a5d6a7;
        }

        .onboarding-step .step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.05);
            font-size: .8rem;
            margin-bottom: .5rem;
            color: inherit;
        }

        .onboarding-step.active .step-num {
            background: rgba(255, 255, 255, .2);
            color: #fff;
        }

        .onboarding-step.done .step-num {
            background: #2e7d32;
            color: #fff;
        }

        .onboarding-panel {
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 2.5rem;
            background: #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .item-list .list-group-item {
            border-radius: 12px !important;
            margin-bottom: 0.75rem;
            border: 1px solid #e2e8f0;
            padding: 1.25rem 1.5rem;
            transition: all 0.2s ease;
            background: #fff;
        }

        .item-list .list-group-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }

        .premium-input {
            padding: 0.85rem 1.15rem !important;
            border-radius: 12px !important;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }

        .premium-input:focus {
            background-color: #fff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        .form-label {
            margin-bottom: 0.65rem;
        }
    </style>
@endsection

@section('content')
    <div class="card premium-card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-5">
                <i class="fa-solid fa-school text-primary fs-1 mb-3"></i>
                <h2 class="fw-bold text-dark mb-2">Configuration de {{ $ecole->name }}</h2>
                <p class="text-muted small mb-0">Complétez ces étapes pour déverrouiller l'accès à tous les menus de
                    l'application.</p>
            </div>

            <div class="onboarding-stepper">
                @php
                    $stepOrder = ['year', 'cycles', 'niveaux', 'classes', 'payments'];
                    $currentIndex = array_search($step, $stepOrder);
                @endphp
                @foreach($stepOrder as $i => $stepKey)
                    @php
                        $meta = $steps[$stepKey];
                        $isActive = $step === $stepKey;
                        $isDone = $currentIndex !== false && $i < $currentIndex;
                    @endphp
                    <div class="onboarding-step {{ $isActive ? 'active' : '' }} {{ $isDone ? 'done' : '' }}">
                        <div class="step-num">
                            @if($isDone)<i class="fa-solid fa-check"></i>@else{{ $meta['number'] }}@endif
                        </div>
                        <div><i class="fa-solid {{ $meta['icon'] }} me-1"></i>{{ $meta['label'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="onboarding-panel">
                @if($step === 'year')
                    <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-calendar-days me-2"></i>1. Année scolaire active
                    </h5>
                    <p class="text-secondary mb-4">Cette année sera définie comme année active de votre établissement. Une seule
                        année active est gérée à la fois dans les paramètres.</p>

                    <form action="{{ route('onboarding.year') }}" method="POST" id="yearForm">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Libellé (ex: 2025-2026)</label>
                            <input type="text" name="libelle" class="form-control premium-input" placeholder="2025-2026"
                                value="{{ old('libelle', $annee ? $annee->libelle : '') }}" required>
                        </div>
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Date de début</label>
                                <input type="date" name="date_debut" class="form-control premium-input"
                                    value="{{ old('date_debut', $annee ? $annee->DateDebut : '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Date de fin</label>
                                <input type="date" name="date_fin" class="form-control premium-input"
                                    value="{{ old('date_fin', $annee ? $annee->DateFin : '') }}" required>
                            </div>
                        </div>
                    </form>

                    <div class="d-flex align-items-center gap-3 mt-5">
                        <button type="submit" form="yearForm" class="btn premium-btn premium-btn-primary px-4 py-2.5">
                            Enregistrer et continuer <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                        @if($annee)
                            <form action="{{ route('onboarding.year.next') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary px-4 py-2.5 rounded-3">
                                    Continuer sans modifier <i class="fa-solid fa-chevron-right ms-2"></i>
                                </button>
                            </form>
                        @endif
                    </div>

                @elseif($step === 'cycles')
                    <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-arrows-spin me-2"></i>2. Cycles scolaires</h5>
                    <p class="text-secondary mb-4">Ajoutez les cycles de votre établissement (Maternelle, Primaire,
                        Secondaire…).</p>

                    <form action="{{ route('onboarding.cycles.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-9">
                                <input type="text" name="cycle" class="form-control premium-input" placeholder="Ex: PRIMAIRE"
                                    required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-2.5"><i
                                        class="fa-solid fa-plus me-2"></i>Ajouter</button>
                            </div>
                        </div>
                    </form>

                    <div class="item-list mb-5">
                        @forelse($cycles as $cyc)
                            <div class="list-group-item d-flex align-items-center justify-content-between shadow-sm">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-circle-check text-success me-3 fs-5"></i>
                                    <span class="fw-semibold text-dark">{{ $cyc->cycle }}</span>
                                </div>
                                <form action="{{ route('onboarding.cycles.destroy', $cyc->idcycle) }}" method="POST" class="m-0"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer ce cycle ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0 border-0">
                                        <i class="fa-solid fa-trash-can fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-muted small">Aucun cycle ajouté pour le moment.</p>
                        @endforelse
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <form action="{{ route('onboarding.previous') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary px-4 py-2.5 rounded-3">
                                <i class="fa-solid fa-arrow-left me-2"></i>Retour
                            </button>
                        </form>
                        <form action="{{ route('onboarding.cycles.next') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn premium-btn premium-btn-primary px-4 py-2.5">
                                Suivant : Niveaux <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                    </div>

                @elseif($step === 'niveaux')
                    <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-layer-group me-2"></i>3. Niveaux d'étude</h5>
                    <p class="text-secondary mb-4">Créez les niveaux rattachés à chaque cycle (CI,CP, 6ème, Terminale…).</p>

                    <form action="{{ route('onboarding.niveaux.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" name="code" class="form-control premium-input" placeholder="Code (ex: CP)"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="libelle" class="form-control premium-input"
                                    placeholder="Libellé (ex: Cours Préparatoire 1)" required>
                            </div>
                            <div class="col-md-3">
                                <select name="idcycle" class="form-select premium-input" required>
                                    <option value="">Choisir un cycle</option>
                                    @foreach($cycles as $cyc)
                                        <option value="{{ $cyc->idcycle }}">{{ $cyc->cycle }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-2.5"><i
                                        class="fa-solid fa-plus me-1"></i> Ajouter</button>
                            </div>
                        </div>
                    </form>

                    <div class="item-list mb-5">
                        @forelse($niveaux as $niv)
                            <div class="list-group-item d-flex align-items-center justify-content-between shadow-sm">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-circle-check text-success me-3 fs-5"></i>
                                    <div>
                                        <strong class="text-dark">{{ $niv->Code }}</strong> — {{ $niv->Libelle }}
                                        <span
                                            class="badge bg-light text-secondary border ms-2">{{ $niv->cycle->cycle ?? '' }}</span>
                                    </div>
                                </div>
                                <form action="{{ route('onboarding.niveaux.destroy', $niv->IdNiveau) }}" method="POST" class="m-0"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer ce niveau ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0 border-0">
                                        <i class="fa-solid fa-trash-can fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-muted small">Aucun niveau ajouté.</p>
                        @endforelse
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <form action="{{ route('onboarding.previous') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary px-4 py-2.5 rounded-3">
                                <i class="fa-solid fa-arrow-left me-2"></i>Retour
                            </button>
                        </form>
                        <form action="{{ route('onboarding.niveaux.next') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn premium-btn premium-btn-primary px-4 py-2.5">
                                Suivant : Classes <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                    </div>

                @elseif($step === 'classes')
                    <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-school me-2"></i>4. Classes</h5>
                    <p class="text-secondary mb-4">Ajoutez les classes physiques pour chaque niveau.</p>

                    <form action="{{ route('onboarding.classes.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-5">
                                <input type="text" name="libelle" class="form-control premium-input" placeholder="Ex: CP1 A"
                                    required>
                            </div>
                            <div class="col-md-5">
                                <select name="niveau_id" class="form-select premium-input" required>
                                    <option value="">Choisir un niveau</option>
                                    @foreach($niveaux as $niv)
                                        <option value="{{ $niv->IdNiveau }}">{{ $niv->Libelle }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-2.5"><i
                                        class="fa-solid fa-plus me-1"></i> Ajouter</button>
                            </div>
                        </div>
                    </form>

                    <div class="item-list mb-5">
                        @forelse($classes as $cls)
                            <div class="list-group-item d-flex align-items-center justify-content-between shadow-sm">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-circle-check text-success me-3 fs-5"></i>
                                    <div>
                                        <strong class="text-dark">{{ $cls->LibelleClasse }}</strong>
                                        <span class="text-muted small ms-2">({{ $cls->niveau->Libelle ?? '' }})</span>
                                    </div>
                                </div>
                                <form action="{{ route('onboarding.classes.destroy', $cls->IdClasse) }}" method="POST" class="m-0"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette classe ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0 border-0">
                                        <i class="fa-solid fa-trash-can fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-muted small">Aucune classe ajoutée.</p>
                        @endforelse
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <form action="{{ route('onboarding.previous') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary px-4 py-2.5 rounded-3">
                                <i class="fa-solid fa-arrow-left me-2"></i>Retour
                            </button>
                        </form>
                        <form action="{{ route('onboarding.classes.next') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn premium-btn premium-btn-primary px-4 py-2.5">
                                Suivant : Frais & Paiements <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                    </div>

                @elseif($step === 'payments')
                    <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-hand-holding-dollar me-2"></i>5. Frais, types de
                        paiement & tranches</h5>
                    <p class="text-secondary mb-4">Définissez les montants par niveau. Les tranches d'échéance sont optionnelles
                        mais recommandées.</p>

                    <div class="p-4 border rounded-4 bg-light mb-4 shadow-sm">
                        <h6 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-list-check me-2"></i>Types de paiement</h6>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($typesPaiement as $tp)
                                <span
                                    class="badge {{ $tp->IsPrincipal ? 'bg-primary' : 'bg-secondary' }} px-3 py-2 fs-7 rounded-3">{{ $tp->LibelleTypePaiement }}</span>
                            @endforeach
                        </div>
                        <form action="{{ route('onboarding.types.store') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-9">
                                <input type="text" name="libelle" class="form-control premium-input"
                                    placeholder="Ex: FRAIS DIVERS, TD…" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-outline-primary w-100 py-2.5"><i
                                        class="fa-solid fa-plus me-1"></i>Ajouter un type</button>
                            </div>
                        </form>
                    </div>

                    <form action="{{ route('onboarding.montants.store') }}" method="POST" class="p-4 border rounded-4 bg-light mb-4 shadow-sm">
                        @csrf
                        <h6 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-table-list me-2"></i>Grille des montants (FCFA)</h6>
                        <div class="table-responsive mb-3 shadow-sm rounded-3">
                            <table class="table table-bordered align-middle mb-0 bg-white">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3 ps-3">Niveau</th>
                                        @foreach($typesPaiement as $tp)
                                            <th class="text-center small py-3">{{ $tp->LibelleTypePaiement }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($niveaux as $niv)
                                        <tr>
                                            <td class="fw-bold text-dark ps-3">{{ $niv->Libelle }}</td>
                                            @foreach($typesPaiement as $tp)
                                                @php
                                                    $val = $fraisGrouped[$niv->IdNiveau][$tp->IdTypePaiement] ?? '';
                                                    if ($val == 0) { $val = ''; }
                                                @endphp
                                                <td style="min-width: 150px; padding: 8px;">
                                                    <input type="number" name="frais[{{ $niv->IdNiveau }}][{{ $tp->IdTypePaiement }}]"
                                                        class="form-control premium-input text-end font-monospace fw-bold" min="0" step="1"
                                                        value="{{ $val }}"
                                                        placeholder="0"
                                                        style="font-size: 14px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 8px; color: #1e3a8a; background-color: #f8fafc; transition: all 0.2s;"
                                                        onfocus="this.style.borderColor='#1572e8'; this.style.backgroundColor='#fff'; this.style.boxShadow='0 0 0 3px rgba(21, 114, 232, 0.15)'"
                                                        onblur="this.style.borderColor='#cbd5e1'; this.style.backgroundColor='#f8fafc'; this.style.boxShadow='none'">
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-success px-4 py-2.5 rounded-3"><i
                                    class="fa-solid fa-floppy-disk me-2"></i>Enregistrer les montants</button>
                        </div>
                    </form>

                    <div class="p-4 border rounded-4 bg-light mb-4 shadow-sm">
                        <h6 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-calendar-days me-2"></i>Tranches d'échéance (optionnel)</h6>
                        <form action="{{ route('onboarding.tranches.store') }}" method="POST" class="row g-3 mb-4">
                            @csrf
                            <div class="col-md-4">
                                <select name="niveau_id" class="form-select premium-input" required>
                                    <option value="">Choisir un niveau</option>
                                    @foreach($niveaux as $niv)
                                        <option value="{{ $niv->IdNiveau }}">{{ $niv->Libelle }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="montant" class="form-control premium-input" placeholder="Montant"
                                    min="1" required>
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="date_limite" class="form-control premium-input" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn premium-btn premium-btn-primary w-100 py-2.5"><i
                                        class="fa-solid fa-plus me-1"></i> Ajouter</button>
                            </div>
                        </form>

                        @foreach($niveaux as $niv)
                            @php $nivTranches = $tranches[$niv->IdNiveau] ?? collect(); @endphp
                            @if($nivTranches->count())
                                <div class="small mb-2 p-2 border-bottom d-flex align-items-center gap-2">
                                    <strong class="text-secondary">{{ $niv->Libelle }} :</strong>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($nivTranches as $t)
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                                {{ number_format($t->MontantTranche, 0, ',', '.') }} F —
                                                {{ date('d/m/Y', strtotime($t->DateLimitePaiement)) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between align-items-stretch gap-4 mt-5">
                        <form action="{{ route('onboarding.previous') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary px-4 py-3 rounded-3 h-100 fs-6">
                                <i class="fa-solid fa-arrow-left me-2"></i>Retour
                            </button>
                        </form>
                        <form action="{{ route('onboarding.complete') }}" method="POST" class="m-0 flex-grow-1">
                            @csrf
                            <button type="submit" class="btn premium-btn premium-btn-primary btn-lg w-100 py-3 rounded-3 fs-6">
                                <i class="fa-solid fa-circle-check me-2"></i>Terminer la configuration et déverrouiller les
                                menus
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection