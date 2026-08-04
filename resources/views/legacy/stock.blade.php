@extends('layouts.app')

@section('title', 'Gestion du Matériel')
@section('page-title', 'Gestion du Matériel')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-boxes-stacked me-2 text-primary"></i>Gestion du Matériel & Inventaire</h4>
            <p class="text-muted small mb-0">Suivez l'état, les affectations et le cycle de vie de vos équipements en temps réel.</p>
        </div>
        <div>
            <a href="{{ route('stock.report') }}" class="btn premium-btn premium-btn-primary rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-file-pdf me-2"></i>Exporter le Rapport PDF
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Section 1 : Disponibilité et Statuts -->
        <div class="col-12 col-xl-6">
            <div class="card premium-card border-0 shadow-sm h-100">
                <div class="premium-card-header bg-gradient bg-primary text-white py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-chart-pie fs-5"></i>
                        <span>Disponibilité & Statuts d'Usage</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 text-center mb-4">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded-4 border">
                                <div class="small text-secondary fw-semibold mb-1">Total Matériels</div>
                                <div class="fs-4 fw-bold text-dark">{{ $stats['total'] }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-success bg-opacity-10 rounded-4 border border-success border-opacity-20">
                                <div class="small text-success fw-semibold mb-1">Disponibles</div>
                                <div class="fs-4 fw-bold text-success">{{ $stats['disponibles'] }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-primary bg-opacity-10 rounded-4 border border-primary border-opacity-20">
                                <div class="small text-primary fw-semibold mb-1">Affectés</div>
                                <div class="fs-4 fw-bold text-primary">{{ $stats['affectes'] }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @php
                            $total = $stats['total'] ?: 1;
                            $pctMaint = round(($stats['maintenance'] / $total) * 100);
                            $pctDef = round(($stats['defectueux'] / $total) * 100);
                            $pctRef = round(($stats['reforme'] / $total) * 100);
                            $pctFinVie = round(($stats['fin_vie'] / $total) * 100);
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-semibold text-secondary"><i class="fa-solid fa-screwdriver-wrench me-2 text-warning"></i>En Maintenance</span>
                                <span class="badge bg-warning bg-opacity-10 text-warning">{{ $stats['maintenance'] }} ({{ $pctMaint }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-warning rounded-pill" role="progressbar" style="width: {{ $pctMaint }}%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-semibold text-secondary"><i class="fa-solid fa-triangle-exclamation me-2 text-danger"></i>Défectueux</span>
                                <span class="badge bg-danger bg-opacity-10 text-danger">{{ $stats['defectueux'] }} ({{ $pctDef }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-danger rounded-pill" role="progressbar" style="width: {{ $pctDef }}%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-semibold text-secondary"><i class="fa-solid fa-ban me-2 text-secondary"></i>Réformés (Hors service)</span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $stats['reforme'] }} ({{ $pctRef }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-secondary rounded-pill" role="progressbar" style="width: {{ $pctRef }}%"></div>
                            </div>
                        </div>
                        <div class="mb-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-semibold text-secondary"><i class="fa-solid fa-hourglass-end me-2 text-dark"></i>Fin de cycle de vie utile</span>
                                <span class="badge bg-dark bg-opacity-10 text-dark">{{ $stats['fin_vie'] }} ({{ $pctFinVie }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-dark rounded-pill" role="progressbar" style="width: {{ $pctFinVie }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2 : État Physique (Catégories d'état) -->
        <div class="col-12 col-xl-6">
            <div class="card premium-card border-0 shadow-sm h-100">
                <div class="premium-card-header bg-gradient bg-primary text-white py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-heart-pulse fs-5"></i>
                        <span>Audit de l'État Physique du Parc</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="space-y-4">
                        @php
                            $total = $stats['total'] ?: 1;
                            $pctNeuf = round(($stats['neuf'] / $total) * 100);
                            $pctBon = round(($stats['bon'] / $total) * 100);
                            $pctUsage = round(($stats['usage'] / $total) * 100);
                            $pctAbime = round(($stats['abime'] / $total) * 100);
                            $pctMauvais = round(($stats['mauvais'] / $total) * 100);
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-dark"><i class="fa-solid fa-circle-check me-2 text-success"></i>Neuf</span>
                                <span class="fw-bold text-success" style="font-size: 0.9rem;">{{ $stats['neuf'] }} ({{ $pctNeuf }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 10px;">
                                <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: {{ $pctNeuf }}%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-dark"><i class="fa-solid fa-face-smile me-2 text-info"></i>Bon état</span>
                                <span class="fw-bold text-info" style="font-size: 0.9rem;">{{ $stats['bon'] }} ({{ $pctBon }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 10px;">
                                <div class="progress-bar bg-info rounded-pill" role="progressbar" style="width: {{ $pctBon }}%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-dark"><i class="fa-solid fa-face-meh me-2 text-warning"></i>Usagé</span>
                                <span class="fw-bold text-warning" style="font-size: 0.9rem;">{{ $stats['usage'] }} ({{ $pctUsage }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 10px;">
                                <div class="progress-bar bg-warning rounded-pill" role="progressbar" style="width: {{ $pctUsage }}%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-dark"><i class="fa-solid fa-face-frown me-2 text-danger"></i>Abîmé</span>
                                <span class="fw-bold text-danger" style="font-size: 0.9rem;">{{ $stats['abime'] }} ({{ $pctAbime }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 10px;">
                                <div class="progress-bar bg-danger rounded-pill" role="progressbar" style="width: {{ $pctAbime }}%"></div>
                            </div>
                        </div>
                        <div class="mb-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-dark"><i class="fa-solid fa-skull-crossbones me-2 text-dark"></i>Mauvais état</span>
                                <span class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $stats['mauvais'] }} ({{ $pctMauvais }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 10px;">
                                <div class="progress-bar bg-dark rounded-pill" role="progressbar" style="width: {{ $pctMauvais }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card premium-card border-0 shadow-sm">
        <div class="card-body p-0">
            <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="stockTabs" role="tablist">
                <li class="nav-item"><button class="nav-link active py-3 fw-bold" data-bs-toggle="tab" data-bs-target="#inventaire-panel"><i class="fa-solid fa-boxes-stacked me-2"></i>Inventaire</button></li>
                <li class="nav-item"><button class="nav-link py-3 fw-bold" data-bs-toggle="tab" data-bs-target="#ajout-panel"><i class="fa-solid fa-plus me-2"></i>Ajouter</button></li>
                <li class="nav-item"><button class="nav-link py-3 fw-bold" data-bs-toggle="tab" data-bs-target="#categories-panel"><i class="fa-solid fa-sitemap me-2"></i>Catégories</button></li>
                <li class="nav-item"><button class="nav-link py-3 fw-bold" data-bs-toggle="tab" data-bs-target="#affectations-panel"><i class="fa-solid fa-user-check me-2"></i>Affectations</button></li>
                <li class="nav-item"><button class="nav-link py-3 fw-bold" data-bs-toggle="tab" data-bs-target="#historique-panel"><i class="fa-solid fa-clock-rotate-left me-2"></i>Historique</button></li>
            </ul>

            <div class="tab-content p-4">
                {{-- INVENTAIRE --}}
                <div class="tab-pane fade show active" id="inventaire-panel">
                    
                    <!-- Barre de Recherche et Filtres Dynamiques (Aesthetics Premium) -->
                    <div class="row g-3 mb-4 align-items-end bg-light p-3 rounded-4 mx-0 border">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fa-solid fa-magnifying-glass me-1"></i> Recherche (numéro d'équipement, nom, lettres...)
                            </label>
                            <div class="position-relative">
                                <span class="position-absolute start-0 top-50 translate-middle-y ps-3 text-secondary" style="z-index: 5;">
                                    <i class="fa-solid fa-search"></i>
                                </span>
                                <input type="text" id="inventorySearch" class="form-control premium-input ps-5" placeholder="Saisir des lettres, code ou nom...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fa-solid fa-filter me-1"></i> Catégorie principale
                            </label>
                            <select id="categoryFilter" class="form-select premium-input">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ strtolower($cat->libelle) }}">{{ $cat->libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fa-solid fa-sitemap me-1"></i> Sous-catégorie
                            </label>
                            <select id="subCategoryFilter" class="form-select premium-input">
                                <option value="">Toutes les sous-catégories</option>
                                @foreach($subcategories as $sub)
                                    <option value="{{ strtolower($sub->libelle) }}" data-parent-category="{{ strtolower($sub->parent?->libelle ?? '') }}">
                                        {{ $sub->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table premium-table align-middle" id="inventoryTable">
                            <thead>
                                <tr>
                                    <th class="sortable-header" data-sort-col="code" style="cursor: pointer; user-select: none;" title="Trier par code unique">
                                        Code unique <i class="fa-solid fa-sort ms-1 text-muted"></i>
                                    </th>
                                    <th class="sortable-header" data-sort-col="designation" style="cursor: pointer; user-select: none;" title="Trier par désignation">
                                        Désignation <i class="fa-solid fa-sort ms-1 text-muted"></i>
                                    </th>
                                    <th class="sortable-header" data-sort-col="category" style="cursor: pointer; user-select: none;" title="Trier par catégorie / sous-catégorie">
                                        Catégorie <i class="fa-solid fa-sort ms-1 text-muted"></i>
                                    </th>
                                    <th>État</th>
                                    <th>État physique</th>
                                    <th>Affecté à</th>
                                    <th>Localisation</th>
                                    <th>Acquisition</th>
                                    <th>Durée survie</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    @php
                                        $parentLibelle = $item->subcategory?->parent?->libelle ?? '';
                                        $subLibelle = $item->subcategory?->libelle ?? '';
                                        $catLabel = ($parentLibelle ? $parentLibelle . ' / ' : '') . ($subLibelle ?: '—');
                                        $etatClass = match($item->etat) {
                                            'disponible' => 'success',
                                            'affecte' => 'primary',
                                            'en_maintenance' => 'warning',
                                            'defectueux', 'reforme' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <tr class="inventory-row" 
                                        data-code="{{ strtolower($item->code) }}" 
                                        data-designation="{{ strtolower($item->designation) }}" 
                                        data-category="{{ strtolower($parentLibelle) }}" 
                                        data-subcategory="{{ strtolower($subLibelle) }}">
                                        <td class="font-monospace fw-bold text-primary">{{ $item->code }}</td>
                                        <td>{{ $item->designation }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $catLabel }}</span></td>
                                        <td><span class="badge bg-{{ $etatClass }}-subtle text-{{ $etatClass }}">{{ $item->etatLabel() }}</span></td>
                                        <td><span class="badge bg-secondary-subtle text-dark border">{{ $item->etat_physique ?? 'Neuf' }}</span></td>
                                        <td>{{ $item->employe ? $item->employe->nom . ' ' . $item->employe->prenom : '—' }}</td>
                                        <td>{{ $item->localisation ?? '—' }}</td>
                                        <td class="small">{{ $item->date_acquisition?->format('d/m/Y') ?? '—' }}</td>
                                        <td class="small fw-semibold text-dark">{{ $item->getSurvivalDuration() }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill" data-bs-toggle="modal" data-bs-target="#traceModal{{ $item->id }}" title="Suivre à la trace">
                                                    <i class="fa-solid fa-route"></i> Tracer
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" data-bs-toggle="modal" data-bs-target="#stateModal{{ $item->id }}" title="Modifier l'état">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    @push('modals')
                                    <div class="modal fade" id="stateModal{{ $item->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form method="POST" action="{{ route('materiels.items.state') }}" class="modal-content border-0 shadow-lg rounded-4">
                                                @csrf
                                                <input type="hidden" name="item_id" value="{{ $item->id }}">
                                                <div class="modal-header"><h5 class="modal-title fw-bold">Modifier — {{ $item->code }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold small">État d'affectation</label>
                                                        <select name="etat" class="form-select premium-input" required>
                                                            @foreach(['disponible','affecte','en_maintenance','defectueux','reforme'] as $e)
                                                                <option value="{{ $e }}" {{ $item->etat === $e ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$e)) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold small">État physique du matériel</label>
                                                        <select name="etat_physique" class="form-select premium-input" required>
                                                            @foreach(['Neuf', 'Bon état', 'Usagé', 'Abîmé', 'Mauvais état'] as $ep)
                                                                <option value="{{ $ep }}" {{ $item->etat_physique === $ep ? 'selected' : '' }}>{{ $ep }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold small">Commentaire</label>
                                                        <textarea name="commentaire" class="form-control premium-input" rows="2"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer"><button type="submit" class="btn premium-btn premium-btn-primary">Enregistrer</button></div>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="traceModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <div class="modal-header bg-light">
                                                    <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-route me-2"></i>Suivi à la trace — {{ $item->code }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="mb-4">
                                                        <span class="small text-secondary fw-bold">Désignation :</span> <span class="fw-bold">{{ $item->designation ?? 'Non spécifiée' }}</span><br>
                                                        <span class="small text-secondary fw-bold">Statut actuel :</span> <span class="badge bg-{{ $etatClass }}-subtle text-{{ $etatClass }}">{{ $item->etatLabel() }}</span> | 
                                                        <span class="small text-secondary fw-bold">Durée de survie :</span> <span class="fw-bold text-success">{{ $item->getSurvivalDuration() }}</span>
                                                    </div>

                                                    <h6 class="fw-bold border-bottom pb-2 mb-3">Chronologie des événements</h6>
                                                    @if($item->events->count() > 0)
                                                        <div class="timeline-container ps-3 border-start" style="border-width: 2px !important; border-color: #cbd5e1 !important;">
                                                            @foreach($item->events as $event)
                                                                <div class="timeline-item position-relative mb-4">
                                                                    <div class="position-absolute" style="left: -24px; top: 2px; width: 14px; height: 14px; border-radius: 50%; background: #1e3a8a; border: 3px solid #fff; box-shadow: 0 0 0 2px #cbd5e1;"></div>
                                                                    <div class="ms-3">
                                                                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                                                                            <strong class="text-dark">{{ $event->typeLabel() }}</strong>
                                                                            <span class="small text-muted font-monospace">{{ $event->created_at ? $event->created_at->format('d/m/Y H:i') : '—' }}</span>
                                                                        </div>
                                                                        @if($event->employe)
                                                                            <div class="small text-secondary mb-1">
                                                                                <i class="fa-solid fa-user me-1"></i> Employé concerné : <strong>{{ $event->employe->nom }} {{ $event->employe->prenom }}</strong>
                                                                            </div>
                                                                        @endif
                                                                        @if($event->etat_physique)
                                                                            <div class="small text-secondary mb-1">
                                                                                <i class="fa-solid fa-heart-pulse me-1"></i> État physique : <strong class="badge bg-secondary-subtle text-dark border">{{ $event->etat_physique }}</strong>
                                                                            </div>
                                                                        @endif
                                                                        @if($event->responsable)
                                                                            <div class="small text-secondary mb-1">
                                                                                <i class="fa-solid fa-user-shield me-1"></i> Enregistré par : <strong>{{ $event->responsable }}</strong>
                                                                            </div>
                                                                        @endif
                                                                        @if($event->commentaire)
                                                                            <div class="p-2 rounded bg-light border-start border-3 border-primary small text-secondary mt-1">
                                                                                {{ $event->commentaire }}
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <p class="text-muted small my-3 text-center">Aucun événement enregistré pour ce matériel.</p>
                                                    @endif
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Fermer</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endpush
                                <tr id="emptyInventoryRow" class="d-none">
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-box-open fs-3 d-block mb-2 text-secondary"></i>
                                        Aucun matériel ne correspond à vos critères de recherche.
                                    </td>
                                </tr>
                                @empty
                                    <tr><td colspan="9" class="text-center py-5 text-muted">Aucun matériel enregistré. Commencez par créer des catégories puis ajoutez des unités.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- AJOUT --}}
                <div class="tab-pane fade" id="ajout-panel">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-layer-group me-2 text-primary"></i>Ajouter des unités</h6>
                                    <p class="small text-muted">Exemple : 10 ordinateurs → 10 codes uniques <code>inf/ordi/1</code> … <code>inf/ordi/10</code></p>
                                    <form action="{{ route('materiels.items.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Sous-catégorie *</label>
                                            <select name="subcategory_id" class="form-select premium-input" required>
                                                <option value="">— Choisir —</option>
                                                @foreach($subcategories as $sub)
                                                    <option value="{{ $sub->id }}">{{ $sub->parent?->libelle }} / {{ $sub->libelle }} ({{ $sub->fullCodePrefix() }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Quantité *</label>
                                            <input type="number" name="quantite" class="form-control premium-input" value="1" min="1" max="500" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Désignation (optionnel)</label>
                                            <input type="text" name="designation" class="form-control premium-input" placeholder="Ex: Ordinateur portable Dell">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Date d'acquisition</label>
                                            <input type="date" name="date_acquisition" class="form-control premium-input" value="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Localisation initiale</label>
                                            <input type="text" name="localisation" class="form-control premium-input" placeholder="Ex: Salle informatique">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">État physique initial</label>
                                            <select name="etat_physique" class="form-select premium-input">
                                                <option value="Neuf" selected>Neuf</option>
                                                <option value="Bon état">Bon état</option>
                                                <option value="Usagé">Usagé</option>
                                                <option value="Abîmé">Abîmé</option>
                                                <option value="Mauvais état">Mauvais état</option>
                                            </select>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-600">Notes</label>
                                            <textarea name="notes" class="form-control premium-input" rows="2"></textarea>
                                        </div>
                                        <button type="submit" class="btn premium-btn premium-btn-primary w-100"><i class="fa-solid fa-plus me-2"></i>Créer les unités</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="alert alert-info border-0 rounded-4">
                                <h6 class="fw-bold"><i class="fa-solid fa-circle-info me-2"></i>Système de codification</h6>
                                <ul class="small mb-0 ps-3">
                                    <li>Chaque <strong>catégorie</strong> a un code court (ex: <code>inf</code> pour Informatique)</li>
                                    <li>Chaque <strong>sous-catégorie</strong> a son code (ex: <code>ordi</code> pour Ordinateur)</li>
                                    <li>Chaque <strong>unité</strong> reçoit un identifiant séquentiel : <code>inf/ordi/12</code></li>
                                    <li>La durée de survie est calculée dynamiquement depuis la date d'acquisition</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CATÉGORIES --}}
                <div class="tab-pane fade" id="categories-panel">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3">Nouvelle catégorie principale</h6>
                                    <form action="{{ route('materiels.categories.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3"><label class="form-label fw-600">Libellé</label><input type="text" name="libelle" class="form-control premium-input" placeholder="Ex: Informatique" required></div>
                                        <div class="mb-3"><label class="form-label fw-600">Code (3-5 car.)</label><input type="text" name="code" class="form-control premium-input" placeholder="Ex: inf" maxlength="20" required></div>
                                        <div class="mb-3"><label class="form-label fw-600">Description</label><textarea name="description" class="form-control premium-input" rows="2"></textarea></div>
                                        <button type="submit" class="btn btn-outline-primary w-100">Créer la catégorie</button>
                                    </form>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3">Nouvelle sous-catégorie</h6>
                                    <form action="{{ route('materiels.categories.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Catégorie parente</label>
                                            <select name="parent_id" class="form-select premium-input" required>
                                                <option value="">— Choisir —</option>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->libelle }} ({{ $cat->code }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3"><label class="form-label fw-600">Libellé</label><input type="text" name="libelle" class="form-control premium-input" placeholder="Ex: Ordinateur" required></div>
                                        <div class="mb-3"><label class="form-label fw-600">Code</label><input type="text" name="code" class="form-control premium-input" placeholder="Ex: ordi" maxlength="20" required></div>
                                        <button type="submit" class="btn btn-outline-success w-100">Créer la sous-catégorie</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            @forelse($categories as $cat)
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-header bg-white fw-bold">
                                        <i class="fa-solid fa-folder me-2 text-warning"></i>{{ $cat->libelle }}
                                        <span class="badge bg-secondary-subtle text-secondary font-monospace ms-2">{{ $cat->code }}</span>
                                    </div>
                                    <div class="card-body p-3">
                                        @if($cat->subcategories->count())
                                            <div class="table-responsive">
                                                <table class="table table-sm mb-0">
                                                    <thead><tr><th>Sous-catégorie</th><th>Code</th><th>Préfixe</th><th>Unités</th></tr></thead>
                                                    <tbody>
                                                        @foreach($cat->subcategories as $sub)
                                                            <tr>
                                                                <td>{{ $sub->libelle }}</td>
                                                                <td class="font-monospace">{{ $sub->code }}</td>
                                                                <td class="font-monospace text-primary">{{ $sub->fullCodePrefix() }}/N</td>
                                                                <td>{{ $sub->items->count() }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <p class="text-muted small mb-0">Aucune sous-catégorie. Ajoutez-en une pour pouvoir enregistrer du matériel.</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 text-muted">Aucune catégorie. Créez d'abord une catégorie principale (ex: Informatique).</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- AFFECTATIONS --}}
                <div class="tab-pane fade" id="affectations-panel">
                    
                    <!-- Barre de Recherche et Filtres Dynamiques pour les Affectations -->
                    <div class="row g-3 mb-4 align-items-end bg-light p-3 rounded-4 mx-0 border">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fa-solid fa-magnifying-glass me-1"></i> Recherche (code, matériel, employé...)
                            </label>
                            <div class="position-relative">
                                <span class="position-absolute start-0 top-50 translate-middle-y ps-3 text-secondary" style="z-index: 5;">
                                    <i class="fa-solid fa-search"></i>
                                </span>
                                <input type="text" id="assignSearch" class="form-control premium-input ps-5" placeholder="Saisir des lettres, code, nom, enseignant...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fa-solid fa-filter me-1"></i> Catégorie
                            </label>
                            <select id="assignCategoryFilter" class="form-select premium-input">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ strtolower($cat->libelle) }}">{{ $cat->libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fa-solid fa-sitemap me-1"></i> Sous-catégorie
                            </label>
                            <select id="assignSubCategoryFilter" class="form-select premium-input">
                                <option value="">Toutes les sous-catégories</option>
                                @foreach($subcategories as $sub)
                                    <option value="{{ strtolower($sub->libelle) }}" data-parent-category="{{ strtolower($sub->parent?->libelle ?? '') }}">
                                        {{ $sub->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fa-solid fa-sort me-1"></i> Trier par
                            </label>
                            <select id="assignSortSelect" class="form-select premium-input">
                                <option value="code_asc">Code (A-Z)</option>
                                <option value="code_desc">Code (Z-A)</option>
                                <option value="designation_asc">Nom (A-Z)</option>
                                <option value="designation_desc">Nom (Z-A)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-5">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-user-plus me-2 text-primary"></i>Affecter à un employé</h6>
                                    <form action="{{ route('materiels.items.assign') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Matériel disponible</label>
                                            <select name="item_id" id="assignItemSelect" class="form-select premium-input" required>
                                                <option value="">— Choisir —</option>
                                                @foreach($items->where('etat', 'disponible') as $item)
                                                    <option value="{{ $item->id }}" 
                                                            data-code="{{ strtolower($item->code) }}" 
                                                            data-designation="{{ strtolower($item->designation) }}" 
                                                            data-category="{{ strtolower($item->subcategory?->parent?->libelle ?? '') }}" 
                                                            data-subcategory="{{ strtolower($item->subcategory?->libelle ?? '') }}">
                                                        {{ $item->code }} — {{ $item->designation }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Employé</label>
                                            <select name="employe_id" class="form-select premium-input" required>
                                                <option value="">— Choisir —</option>
                                                @foreach($employes as $emp)
                                                    <option value="{{ $emp->idemploye }}">{{ $emp->nom }} {{ $emp->prenom }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">État physique lors de l'affectation</label>
                                            <select name="etat_physique" class="form-select premium-input">
                                                <option value="">— Conserver l'état actuel —</option>
                                                <option value="Neuf">Neuf</option>
                                                <option value="Bon état">Bon état</option>
                                                <option value="Usagé">Usagé</option>
                                                <option value="Abîmé">Abîmé</option>
                                                <option value="Mauvais état">Mauvais état</option>
                                            </select>
                                        </div>
                                        <div class="mb-4"><label class="form-label fw-600">Commentaire</label><textarea name="commentaire" class="form-control premium-input" rows="2"></textarea></div>
                                        <button type="submit" class="btn premium-btn premium-btn-primary w-100">Affecter</button>
                                    </form>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm mt-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-rotate-left me-2 text-success"></i>Retour au stock</h6>
                                    <form action="{{ route('materiels.items.return') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Matériel affecté</label>
                                            <select name="item_id" id="returnItemSelect" class="form-select premium-input" required>
                                                <option value="">— Choisir —</option>
                                                @foreach($items->where('etat', 'affecte') as $item)
                                                    <option value="{{ $item->id }}"
                                                            data-code="{{ strtolower($item->code) }}" 
                                                            data-designation="{{ strtolower($item->designation) }}" 
                                                            data-category="{{ strtolower($item->subcategory?->parent?->libelle ?? '') }}" 
                                                            data-subcategory="{{ strtolower($item->subcategory?->libelle ?? '') }}"
                                                            data-employe="{{ strtolower($item->employe?->nom . ' ' . $item->employe?->prenom) }}">
                                                        {{ $item->code }} → {{ $item->employe?->nom }} {{ $item->employe?->prenom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3"><label class="form-label fw-600">Nouvelle localisation</label><input type="text" name="localisation" class="form-control premium-input"></div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">État physique lors du retour</label>
                                            <select name="etat_physique" class="form-select premium-input">
                                                <option value="">— Conserver l'état actuel —</option>
                                                <option value="Neuf">Neuf</option>
                                                <option value="Bon état">Bon état</option>
                                                <option value="Usagé">Usagé</option>
                                                <option value="Abîmé">Abîmé</option>
                                                <option value="Mauvais état">Mauvais état</option>
                                            </select>
                                        </div>
                                        <div class="mb-4"><label class="form-label fw-600">Commentaire</label><textarea name="commentaire" class="form-control premium-input" rows="2"></textarea></div>
                                        <button type="submit" class="btn btn-outline-success w-100">Enregistrer le retour</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                                                            <h6 class="fw-bold mb-3">Matériels actuellement affectés</h6>
                                                            <div class="table-responsive">
                                                                <table class="table premium-table align-middle" id="assignedTable">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Code</th>
                                                                            <th>Désignation</th>
                                                                            <th>Catégorie</th>
                                                                            <th>Employé</th>
                                                                            <th>État physique</th>
                                                                            <th>Depuis</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse($items->where('etat', 'affecte') as $item)
                                                                            @php 
                                                                                $lastAssign = $item->events->where('type', 'affectation')->first(); 
                                                                                $parentLib = $item->subcategory?->parent?->libelle ?? '';
                                                                                $subLib = $item->subcategory?->libelle ?? '';
                                                                                $catLabel = ($parentLib ? $parentLib . ' / ' : '') . ($subLib ?: '—');
                                                                            @endphp
                                                                            <tr class="assigned-row"
                                                                                data-code="{{ strtolower($item->code) }}"
                                                                                data-designation="{{ strtolower($item->designation) }}"
                                                                                data-category="{{ strtolower($parentLib) }}"
                                                                                data-subcategory="{{ strtolower($subLib) }}"
                                                                                data-employe="{{ strtolower($item->employe?->nom . ' ' . $item->employe?->prenom) }}">
                                                                                <td class="font-monospace fw-bold">{{ $item->code }}</td>
                                                                                <td>{{ $item->designation }}</td>
                                                                                <td><span class="badge bg-light text-dark border">{{ $catLabel }}</span></td>
                                                                                <td>{{ $item->employe?->nom }} {{ $item->employe?->prenom }}</td>
                                                                                <td><span class="badge bg-secondary-subtle text-dark border">{{ $item->etat_physique ?? 'Neuf' }}</span></td>
                                                                                <td class="small text-muted">{{ $lastAssign?->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                                                            </tr>
                                                                        @empty
                                                                            <tr><td colspan="6" class="text-center text-muted py-4">Aucune affectation en cours.</td></tr>
                                                                        @endforelse
                                                                        <tr id="emptyAssignedRow" class="d-none">
                                                                            <td colspan="6" class="text-center py-4 text-muted">
                                                                                <i class="fa-solid fa-box-open fs-3 d-block mb-2 text-secondary"></i>
                                                                                Aucun matériel affecté ne correspond aux critères de recherche.
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                    </div>
                </div>

                {{-- HISTORIQUE --}}
                <div class="tab-pane fade" id="historique-panel">
                    <div class="table-responsive">
                        <table class="table premium-table align-middle">
                            <thead><tr><th>Date</th><th>Matériel</th><th>Événement</th><th>État physique</th><th>Employé</th><th>Responsable</th><th>Commentaire</th></tr></thead>
                            <tbody>
                                @forelse($recentEvents as $event)
                                    <tr>
                                        <td class="small">{{ $event->created_at?->format('d/m/Y H:i') }}</td>
                                        <td class="font-monospace fw-bold">{{ $event->item?->code ?? '—' }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $event->typeLabel() }}</span></td>
                                        <td><span class="badge bg-secondary-subtle text-dark border">{{ $event->etat_physique ?? '—' }}</span></td>
                                        <td>{{ $event->employe ? $event->employe->nom . ' ' . $event->employe->prenom : '—' }}</td>
                                        <td>{{ $event->responsable }}</td>
                                        <td class="small text-muted">{{ $event->commentaire ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center py-5 text-muted">Aucun événement enregistré.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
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
        // 1. Gestion de la persistance de l'onglet actif après rechargement
        const activeTab = localStorage.getItem('activeStockTab') || '#inventaire-panel';
        const tabTriggerEl = document.querySelector(`button[data-bs-target="${activeTab}"]`);
        if (tabTriggerEl) {
            const tab = bootstrap.Tab.getOrCreateInstance(tabTriggerEl);
            tab.show();
        }

        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            const target = $(e.target).attr('data-bs-target');
            localStorage.setItem('activeStockTab', target);
        });

        // 2. Filtrage dynamique en temps réel
        function filterInventory() {
            const searchVal = $('#inventorySearch').val().toLowerCase().trim();
            const categoryVal = $('#categoryFilter').val();
            const subCategoryVal = $('#subCategoryFilter').val();

            let visibleCount = 0;

            $('.inventory-row').each(function() {
                const code = $(this).attr('data-code') || '';
                const designation = $(this).attr('data-designation') || '';
                const category = $(this).attr('data-category') || '';
                const subcategory = $(this).attr('data-subcategory') || '';

                const matchesSearch = !searchVal || code.includes(searchVal) || designation.includes(searchVal);
                const matchesCategory = !categoryVal || category === categoryVal;
                const matchesSubcategory = !subCategoryVal || subcategory === subCategoryVal;

                if (matchesSearch && matchesCategory && matchesSubcategory) {
                    $(this).removeClass('d-none');
                    visibleCount++;
                } else {
                    $(this).addClass('d-none');
                }
            });

            if (visibleCount === 0) {
                $('#emptyInventoryRow').removeClass('d-none');
            } else {
                $('#emptyInventoryRow').addClass('d-none');
            }
        }

        $('#inventorySearch').on('keyup input', filterInventory);
        $('#subCategoryFilter').on('change', filterInventory);

        // 3. Liaison dynamique catégorie -> sous-catégorie
        $('#categoryFilter').on('change', function() {
            const selectedCat = $(this).val();
            
            // Réinitialiser la sélection de sous-catégorie
            $('#subCategoryFilter').val('');
            
            $('#subCategoryFilter option').each(function() {
                const parentCat = $(this).attr('data-parent-category');
                if (!selectedCat || !parentCat || parentCat === selectedCat) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            
            filterInventory();
        });

        // 4. Tri de l'inventaire en cliquant sur les en-têtes de colonnes
        let currentSortCol = '';
        let currentSortDir = 'asc';

        $('.sortable-header').on('click', function() {
            const colName = $(this).attr('data-sort-col');
            const tbody = $('#inventoryTable tbody');
            const rows = $('.inventory-row').get();

            if (currentSortCol === colName) {
                currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortCol = colName;
                currentSortDir = 'asc';
            }

            rows.sort(function(a, b) {
                let valA = $(a).attr('data-' + colName) || '';
                let valB = $(b).attr('data-' + colName) || '';

                // Tri naturel / alphabétique
                return currentSortDir === 'asc' 
                    ? valA.localeCompare(valB, undefined, {numeric: true, sensitivity: 'base'})
                    : valB.localeCompare(valA, undefined, {numeric: true, sensitivity: 'base'});
            });

            // Mettre à jour les icônes de tri
            $('.sortable-header').each(function() {
                const col = $(this).attr('data-sort-col');
                const icon = $(this).find('i');
                if (col === colName) {
                    if (currentSortDir === 'asc') {
                        icon.attr('class', 'fa-solid fa-sort-up ms-1 text-primary');
                    } else {
                        icon.attr('class', 'fa-solid fa-sort-down ms-1 text-primary');
                    }
                } else {
                    icon.attr('class', 'fa-solid fa-sort ms-1 text-muted');
                }
            });

            // Réorganiser les lignes dans le DOM
            rows.forEach(row => tbody.append(row));
            // Garder l'indicateur d'absence en bas
            tbody.append($('#emptyInventoryRow'));
        });

        // 5. Filtrage dynamique pour le panneau d'Affectations
        function filterAssignTab() {
            const searchVal = $('#assignSearch').val().toLowerCase().trim();
            const categoryVal = $('#assignCategoryFilter').val();
            const subCategoryVal = $('#assignSubCategoryFilter').val();

            // A. Filtrer la table des matériels actuellement affectés (à droite)
            let visibleAssignedCount = 0;
            $('.assigned-row').each(function() {
                const code = $(this).attr('data-code') || '';
                const designation = $(this).attr('data-designation') || '';
                const category = $(this).attr('data-category') || '';
                const subcategory = $(this).attr('data-subcategory') || '';
                const employe = $(this).attr('data-employe') || '';

                const matchesSearch = !searchVal || code.includes(searchVal) || designation.includes(searchVal) || employe.includes(searchVal);
                const matchesCategory = !categoryVal || category === categoryVal;
                const matchesSubcategory = !subCategoryVal || subcategory === subCategoryVal;

                if (matchesSearch && matchesCategory && matchesSubcategory) {
                    $(this).removeClass('d-none');
                    visibleAssignedCount++;
                } else {
                    $(this).addClass('d-none');
                }
            });

            if (visibleAssignedCount === 0) {
                $('#emptyAssignedRow').removeClass('d-none');
            } else {
                $('#emptyAssignedRow').addClass('d-none');
            }

            // B. Filtrer les options du dropdown "Matériel disponible" (à gauche)
            $('#assignItemSelect option').each(function() {
                // Skip placeholder option
                if (!$(this).val()) return;

                const code = $(this).attr('data-code') || '';
                const designation = $(this).attr('data-designation') || '';
                const category = $(this).attr('data-category') || '';
                const subcategory = $(this).attr('data-subcategory') || '';

                const matchesSearch = !searchVal || code.includes(searchVal) || designation.includes(searchVal);
                const matchesCategory = !categoryVal || category === categoryVal;
                const matchesSubcategory = !subCategoryVal || subcategory === subCategoryVal;

                if (matchesSearch && matchesCategory && matchesSubcategory) {
                    $(this).removeClass('d-none').prop('disabled', false);
                } else {
                    $(this).addClass('d-none').prop('disabled', true);
                }
            });

            // C. Filtrer les options du dropdown "Matériel affecté" (à gauche)
            $('#returnItemSelect option').each(function() {
                // Skip placeholder option
                if (!$(this).val()) return;

                const code = $(this).attr('data-code') || '';
                const designation = $(this).attr('data-designation') || '';
                const category = $(this).attr('data-category') || '';
                const subcategory = $(this).attr('data-subcategory') || '';
                const employe = $(this).attr('data-employe') || '';

                const matchesSearch = !searchVal || code.includes(searchVal) || designation.includes(searchVal) || employe.includes(searchVal);
                const matchesCategory = !categoryVal || category === categoryVal;
                const matchesSubcategory = !subCategoryVal || subcategory === subCategoryVal;

                if (matchesSearch && matchesCategory && matchesSubcategory) {
                    $(this).removeClass('d-none').prop('disabled', false);
                } else {
                    $(this).addClass('d-none').prop('disabled', true);
                }
            });
        }

        $('#assignSearch').on('keyup input', filterAssignTab);
        $('#assignSubCategoryFilter').on('change', filterAssignTab);

        // Liaison catégorie -> sous-catégorie pour le panneau d'Affectations
        $('#assignCategoryFilter').on('change', function() {
            const selectedCat = $(this).val();
            
            // Réinitialiser la sélection de sous-catégorie
            $('#assignSubCategoryFilter').val('');
            
            $('#assignSubCategoryFilter option').each(function() {
                const parentCat = $(this).attr('data-parent-category');
                if (!selectedCat || !parentCat || parentCat === selectedCat) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            
            filterAssignTab();
        });

        // Fonctions de tri pour les select d'affectations
        function sortSelectOptions(selectId, attributeName, direction) {
            const select = $(selectId);
            const options = select.find('option').get();
            if (options.length <= 1) return;
            
            // Conserver le premier élément placeholder
            const placeholder = options.shift();

            options.sort(function(a, b) {
                let valA = $(a).attr('data-' + attributeName) || '';
                let valB = $(b).attr('data-' + attributeName) || '';

                if (direction === 'asc') {
                    return valA.localeCompare(valB, undefined, {numeric: true, sensitivity: 'base'});
                } else {
                    return valB.localeCompare(valA, undefined, {numeric: true, sensitivity: 'base'});
                }
            });

            select.empty().append(placeholder);
            options.forEach(opt => select.append(opt));
        }

        // Fonction de tri pour le tableau des matériels affectés
        function sortAssignedTable(attributeName, direction) {
            const tbody = $('#assignedTable tbody');
            const rows = $('.assigned-row').get();
            const emptyRow = $('#emptyAssignedRow');

            rows.sort(function(a, b) {
                let valA = $(a).attr('data-' + attributeName) || '';
                let valB = $(b).attr('data-' + attributeName) || '';

                if (direction === 'asc') {
                    return valA.localeCompare(valB, undefined, {numeric: true, sensitivity: 'base'});
                } else {
                    return valB.localeCompare(valA, undefined, {numeric: true, sensitivity: 'base'});
                }
            });

            rows.forEach(row => tbody.append(row));
            tbody.append(emptyRow);
        }

        // Événement de tri sur le sélecteur d'affectations
        $('#assignSortSelect').on('change', function() {
            const val = $(this).val();
            const parts = val.split('_');
            const field = parts[0]; // 'code' or 'designation'
            const dir = parts[1];   // 'asc' or 'desc'

            // Trier les listes déroulantes de gauche
            sortSelectOptions('#assignItemSelect', field, dir);
            sortSelectOptions('#returnItemSelect', field, dir);

            // Trier le tableau de droite
            sortAssignedTable(field, dir);
        });

        // Exécuter un tri initial par Code (A-Z) par défaut
        sortSelectOptions('#assignItemSelect', 'code', 'asc');
        sortSelectOptions('#returnItemSelect', 'code', 'asc');
        sortAssignedTable('code', 'asc');
    });
</script>
@endsection
