@extends('layouts.app')

@slot('title', 'Journal des Événements')

@section('styles')
<style>
    .form-check-input {
        accent-color: #dc3545;
        transition: none !important;
    }
    .form-check-input[type="checkbox"]:checked {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        transition: none !important;
    }
    .premium-table tr, 
    .premium-table td,
    .table-danger,
    .table-danger td {
        transition: none !important;
    }
    .table-danger,
    .table-danger td {
        background-color: rgba(220, 53, 69, 0.12) !important;
    }
</style>
@endsection

@section('page-title', 'Journal des Événements & Audit de Sécurité')

@section('content')
<div class="card premium-card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.logs') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary">Recherche</label>
                <input type="text" name="search" class="form-control premium-input" placeholder="Action, IP, utilisateur..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-secondary">Utilisateur</label>
                <select name="user_id" class="form-select premium-input">
                    <option value="">Tous</option>
                    @foreach($logUsers as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-secondary">Du</label>
                <input type="date" name="date_debut" class="form-control premium-input" value="{{ request('date_debut') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-secondary">Au</label>
                <input type="date" name="date_fin" class="form-control premium-input" value="{{ request('date_fin') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-secondary">Tri</label>
                <select name="sort_by" class="form-select premium-input">
                    <option value="created_at" {{ $sortBy === 'created_at' ? 'selected' : '' }}>Date</option>
                    <option value="action" {{ $sortBy === 'action' ? 'selected' : '' }}>Action</option>
                    <option value="ip_address" {{ $sortBy === 'ip_address' ? 'selected' : '' }}>Adresse IP</option>
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label small fw-bold text-secondary">Ordre</label>
                <select name="sort_dir" class="form-select premium-input">
                    <option value="desc" {{ $sortDir === 'desc' ? 'selected' : '' }}>↓</option>
                    <option value="asc" {{ $sortDir === 'asc' ? 'selected' : '' }}>↑</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn premium-btn premium-btn-primary px-4">
                    <i class="fa-solid fa-filter me-1"></i>Filtrer / Trier
                </button>
                <a href="{{ route('admin.logs') }}" class="btn btn-outline-secondary">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<form method="POST" action="{{ route('admin.logs.destroy') }}" id="logsDeleteForm">
    @csrf
    @foreach(request()->only(['search', 'user_id', 'date_debut', 'date_fin', 'sort_by', 'sort_dir']) as $key => $val)
        @if($val)<input type="hidden" name="redirect_{{ $key }}" value="{{ $val }}">@endif
    @endforeach

    <div class="card premium-card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom flex-wrap gap-2">
            <div>
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-list-check me-2 text-primary"></i>Historique des Activités</h5>
                <span class="text-muted small">Journal d'audit des actions exécutées au sein de votre école</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill fw-bold">
                    {{ $logs->total() }} log(s)
                </span>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold" id="bulkDeleteTriggerBtn" data-bs-toggle="modal" data-bs-target="#confirmBulkDeleteModal" disabled>
                    <i class="fa-solid fa-trash me-1"></i>Supprimer la sélection
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table premium-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 40px;">
                                <input type="checkbox" class="form-check-input" id="selectAllLogs">
                            </th>
                            <th style="width: 180px;">
                                <a href="{{ route('admin.logs', array_merge(request()->query(), ['sort_by' => 'created_at', 'sort_dir' => ($sortBy === 'created_at' && $sortDir === 'desc') ? 'asc' : 'desc'])) }}" class="text-decoration-none text-dark">
                                    Date & Heure @if($sortBy === 'created_at')<i class="fa-solid fa-sort-{{ $sortDir === 'asc' ? 'up' : 'down' }} ms-1 small"></i>@endif
                                </a>
                            </th>
                            <th style="width: 200px;">Utilisateur</th>
                            <th>
                                <a href="{{ route('admin.logs', array_merge(request()->query(), ['sort_by' => 'action', 'sort_dir' => ($sortBy === 'action' && $sortDir === 'desc') ? 'asc' : 'desc'])) }}" class="text-decoration-none text-dark">
                                    Action effectuée @if($sortBy === 'action')<i class="fa-solid fa-sort-{{ $sortDir === 'asc' ? 'up' : 'down' }} ms-1 small"></i>@endif
                                </a>
                            </th>
                            <th style="width: 150px;">
                                <a href="{{ route('admin.logs', array_merge(request()->query(), ['sort_by' => 'ip_address', 'sort_dir' => ($sortBy === 'ip_address' && $sortDir === 'desc') ? 'asc' : 'desc'])) }}" class="text-decoration-none text-dark">
                                    Adresse IP @if($sortBy === 'ip_address')<i class="fa-solid fa-sort-{{ $sortDir === 'asc' ? 'up' : 'down' }} ms-1 small"></i>@endif
                                </a>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr class="log-row cursor-pointer log-row-hover"
                                data-date="{{ date('d/m/Y', strtotime($log->created_at)) }}" 
                                data-time="{{ date('H:i:s', strtotime($log->created_at)) }}"
                                data-user="{{ $log->user ? $log->user->name : 'Système' }}"
                                data-role="{{ $log->user ? ucfirst($log->user->role) : 'Système' }}"
                                data-action="{{ $log->action }}"
                                data-ip="{{ $log->ip_address }}"
                                data-location="{{ $log->location ?? 'Non spécifiée' }}"
                                data-device="{{ $log->device ?? 'Non spécifié' }}">
                                <td class="ps-4">
                                    <input type="checkbox" class="form-check-input log-checkbox" name="log_ids[]" value="{{ $log->id }}">
                                </td>
                                <td>
                                    <span class="d-block fw-bold text-dark small">{{ date('d/m/Y', strtotime($log->created_at)) }}</span>
                                    <span class="text-muted font-monospace" style="font-size: 12px;">{{ date('H:i:s', strtotime($log->created_at)) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($log->user ? $log->user->name : 'Système') }}&background=64748b&color=fff&rounded=true" alt="Avatar" width="30" height="30">
                                        <div>
                                            <span class="d-block fw-semibold small">{{ $log->user ? $log->user->name : 'Système' }}</span>
                                            <span class="badge bg-light text-secondary font-monospace" style="font-size: 10px;">
                                                {{ $log->user ? ucfirst($log->user->role) : 'System' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-dark fw-medium">{{ $log->action }}</span></td>
                                <td>
                                    <span class="badge bg-light text-secondary font-monospace border px-2 py-1">{{ $log->ip_address }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr class="no-click">
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="fa-solid fa-folder-open fs-2 mb-2 d-block"></i>
                                    Aucun log ne correspond à vos critères.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($logs->hasPages())
            <div class="card-footer bg-light p-3 d-flex justify-content-end">
                {{ $logs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</form>

<div class="card border-danger border-opacity-25 mt-4">
    <div class="card-body p-4">
        <h6 class="fw-bold text-danger mb-2"><i class="fa-solid fa-triangle-exclamation me-2"></i>Purge avancée</h6>
        <p class="small text-muted mb-3">Supprime tous les logs correspondant aux filtres actifs (recherche et dates). Action irréversible.</p>
        
        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#confirmPurgeModal">
            <i class="fa-solid fa-broom me-1"></i>Purger les logs filtrés
        </button>
    </div>
</div>

@push('modals')
<!-- Log Detail Modal -->
<div class="modal fade" id="logDetailModal" tabindex="-1" aria-labelledby="logDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-premium border-0 shadow-lg" style="background-color: #ffffff;">
            <div class="modal-header modal-header-premium bg-gradient-blue text-white">
                <h5 class="modal-title fw-bold text-white" id="logDetailModalLabel">
                    <i class="fa-solid fa-circle-info me-2"></i>Détails du Log
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3 d-flex flex-column gap-1">
                    <span class="text-secondary small fw-bold"><i class="fa-solid fa-clock me-1"></i>Date & Heure</span>
                    <span id="modalLogDate" class="text-dark fw-semibold font-monospace"></span>
                </div>
                <hr class="my-3 opacity-50">
                <div class="row g-3">
                    <div class="col-6">
                        <span class="text-secondary small fw-bold"><i class="fa-solid fa-user me-1"></i>Utilisateur</span>
                        <span id="modalLogUser" class="d-block text-dark fw-semibold"></span>
                    </div>
                    <div class="col-6">
                        <span class="text-secondary small fw-bold"><i class="fa-solid fa-user-shield me-1"></i>Rôle</span>
                        <span id="modalLogRole" class="d-block text-dark fw-semibold"></span>
                    </div>
                </div>
                <hr class="my-3 opacity-50">
                <div class="mb-3 d-flex flex-column gap-1">
                    <span class="text-secondary small fw-bold"><i class="fa-solid fa-pen-nib me-1"></i>Action effectuée</span>
                    <div class="p-3 bg-light rounded-4 border border-light shadow-sm">
                        <span id="modalLogAction" class="text-dark fw-medium" style="word-break: break-word;"></span>
                    </div>
                </div>
                <hr class="my-3 opacity-50">
                <div class="row g-3">
                    <div class="col-6">
                        <span class="text-secondary small fw-bold"><i class="fa-solid fa-network-wired me-1"></i>Adresse IP</span>
                        <span id="modalLogIp" class="d-block text-dark font-monospace fw-semibold"></span>
                    </div>
                    <div class="col-6">
                        <span class="text-secondary small fw-bold"><i class="fa-solid fa-location-dot me-1"></i>Localisation</span>
                        <span id="modalLogLocation" class="d-block text-dark fw-semibold"></span>
                    </div>
                </div>
                <hr class="my-3 opacity-50">
                <div class="mb-0 d-flex flex-column gap-1">
                    <span class="text-secondary small fw-bold"><i class="fa-solid fa-laptop-code me-1"></i>Équipement (Device)</span>
                    <span id="modalLogDevice" class="text-dark fw-semibold"></span>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end">
                <button type="button" class="btn premium-btn premium-btn-primary rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Delete Confirmation Modal -->
<div class="modal fade" id="confirmBulkDeleteModal" tabindex="-1" aria-labelledby="confirmBulkDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background-color: #ffffff; color: #212529;">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold text-white" id="confirmBulkDeleteModalLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>Confirmer la suppression
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-start">
                <p class="mb-2 text-dark">Vous êtes sur le point de supprimer définitivement <span id="selectedLogsCountModal" class="fw-bold text-danger">0</span> log(s) sélectionné(s).</p>
                <div class="alert alert-warning border-0 small mb-0 mt-3 text-dark">
                    <i class="fa-solid fa-circle-exclamation me-2"></i><strong>Attention :</strong> Cette action est irréversible et supprimera définitivement ces données d'audit.
                </div>
            </div>
            <div class="modal-footer bg-light p-3 border-top-0 d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger rounded-pill px-4" id="submitBulkDeleteBtn">
                    Confirmer la suppression
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Purge Confirmation Modal -->
<div class="modal fade" id="confirmPurgeModal" tabindex="-1" aria-labelledby="confirmPurgeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background-color: #ffffff; color: #212529;">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold text-white" id="confirmPurgeModalLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>Confirmer la purge
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-start">
                <p class="mb-3 text-dark">Vous êtes sur le point de purger définitivement les logs correspondant aux filtres actifs suivants :</p>
                
                <div class="p-3 bg-light rounded-4 border mb-3">
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                        <li>
                            <span class="text-secondary small fw-bold"><i class="fa-solid fa-magnifying-glass me-1"></i> Recherche :</span>
                            <span class="fw-semibold text-dark">{{ request('search') ?: 'Toutes' }}</span>
                        </li>
                        <li>
                            <span class="text-secondary small fw-bold"><i class="fa-solid fa-user me-1"></i> Utilisateur :</span>
                            <span class="fw-semibold text-dark">
                                @if(request('user_id'))
                                    {{ \App\Models\User::find(request('user_id'))?->name ?? 'Inconnu' }}
                                @else
                                    Tous
                                @endif
                            </span>
                        </li>
                        <li>
                            <span class="text-secondary small fw-bold"><i class="fa-solid fa-calendar-days me-1"></i> Période :</span>
                            <span class="fw-semibold text-dark font-monospace">
                                @if(request('date_debut') && request('date_fin'))
                                    Du {{ \Carbon\Carbon::parse(request('date_debut'))->format('d/m/Y') }} au {{ \Carbon\Carbon::parse(request('date_fin'))->format('d/m/Y') }}
                                @elseif(request('date_debut'))
                                    Depuis le {{ \Carbon\Carbon::parse(request('date_debut'))->format('d/m/Y') }}
                                @elseif(request('date_fin'))
                                    Jusqu'au {{ \Carbon\Carbon::parse(request('date_fin'))->format('d/m/Y') }}
                                @else
                                    Tout l'historique
                                @endif
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="alert alert-danger border-0 small mb-0 mt-3 text-dark">
                    <i class="fa-solid fa-circle-exclamation me-2"></i><strong>Attention :</strong> Cette action est irréversible et supprimera définitivement ces données d'audit.
                </div>
            </div>
            <div class="modal-footer bg-light p-3 border-top-0 d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Annuler</button>
                <form method="POST" action="{{ route('admin.logs.purge') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="confirm" value="1">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="date_debut" value="{{ request('date_debut') }}">
                    <input type="hidden" name="date_fin" value="{{ request('date_fin') }}">
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        Confirmer la purge
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endpush
@endsection

@section('scripts')
<script>
    const bulkDeleteBtn = document.getElementById('bulkDeleteTriggerBtn');
    const selectAllLogs = document.getElementById('selectAllLogs');
    const logCheckboxes = document.querySelectorAll('.log-checkbox');

    function updateBulkDeleteBtnState() {
        const checkedCount = document.querySelectorAll('.log-checkbox:checked').length;
        if (bulkDeleteBtn) {
            bulkDeleteBtn.disabled = (checkedCount === 0);
        }
        
        // Highlight checked rows
        logCheckboxes.forEach(cb => {
            const row = cb.closest('tr');
            if (row) {
                if (cb.checked) {
                    row.classList.add('table-danger');
                } else {
                    row.classList.remove('table-danger');
                }
            }
        });
    }

    if (selectAllLogs) {
        selectAllLogs.addEventListener('change', function () {
            logCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateBulkDeleteBtnState();
        });
    }

    logCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            if (!this.checked && selectAllLogs) {
                selectAllLogs.checked = false;
            } else if (document.querySelectorAll('.log-checkbox:checked').length === logCheckboxes.length && selectAllLogs) {
                selectAllLogs.checked = true;
            }
            updateBulkDeleteBtnState();
        });
    });

    // Initialize state
    updateBulkDeleteBtnState();

    // Confirm button in modal
    document.getElementById('submitBulkDeleteBtn')?.addEventListener('click', function() {
        document.getElementById('logsDeleteForm')?.submit();
    });

    // Set count in bulk delete modal
    document.getElementById('bulkDeleteTriggerBtn')?.addEventListener('click', function() {
        const checkedCount = document.querySelectorAll('.log-checkbox:checked').length;
        const countSpanModal = document.getElementById('selectedLogsCountModal');
        if (countSpanModal) {
            countSpanModal.textContent = checkedCount;
        }
    });

    document.querySelectorAll('.log-row').forEach(row => {
        row.addEventListener('click', function(e) {
            // Don't trigger if clicked on the checkbox column, checkbox itself, or any input/label/action element
            if (e.target.closest('.log-checkbox') || e.target.classList.contains('log-checkbox') || e.target.closest('td:first-child')) {
                return;
            }
            
            // Populate modal
            document.getElementById('modalLogDate').textContent = this.dataset.date + ' à ' + this.dataset.time;
            document.getElementById('modalLogUser').textContent = this.dataset.user;
            document.getElementById('modalLogRole').textContent = this.dataset.role;
            document.getElementById('modalLogAction').textContent = this.dataset.action;
            document.getElementById('modalLogIp').textContent = this.dataset.ip;
            document.getElementById('modalLogLocation').textContent = this.dataset.location;
            document.getElementById('modalLogDevice').textContent = this.dataset.device;
            
            // Show modal
            const modalEl = document.getElementById('logDetailModal');
            const myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
            myModal.show();
        });
    });
</script>
@endsection

