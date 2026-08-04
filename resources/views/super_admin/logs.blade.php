@extends('layouts.app')

@section('title', 'Journal des Logs Système - OptiSchool')
@section('page-title', 'Surveillance des Logs')

@section('content')
<!-- Page Header Title block -->
<div class="d-flex align-items-center justify-content-between mb-4 pb-2">
    <div>
        <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-list-check text-primary me-2"></i>Surveillance des Actions Système</h3>
        <p class="text-muted mb-0 small">Visualisez en temps réel l'ensemble des requêtes, des actions critiques et des alertes de sécurité.</p>
    </div>
</div>

<div class="card border-0 shadow rounded-4 p-4 mb-5" style="background: white; border: 1px solid #e2e8f0 !important;">
    <!-- Filter Bar -->
    <form action="{{ route('super-admin.logs') }}" method="GET" class="row g-3 align-items-center mb-4 pb-3 border-bottom">
        <div class="col-12 col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary" style="border: 2px solid #1572e8 !important; border-top-left-radius: 12px; border-bottom-left-radius: 12px;"><i class="fa-solid fa-search"></i></span>
                <input type="text" name="search" class="form-control premium-input border-start-0" placeholder="Rechercher par action, IP, lieu..." value="{{ $search }}" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
            </div>
        </div>
        <div class="col-12 col-md-3">
            <select name="ecole_id" class="form-select premium-input" onchange="this.form.submit()">
                <option value="">Tous les établissements</option>
                @foreach($schools as $school)
                    <option value="{{ $school->id }}" {{ $ecole_id == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3">
            <div class="form-check form-switch p-0 d-flex align-items-center gap-2 mt-2 mt-md-0">
                <input class="form-check-input ms-0 mt-0" type="checkbox" name="suspicious" id="suspiciousSwitch" value="1" {{ $suspiciousOnly ? 'checked' : '' }} onchange="this.form.submit()" style="width: 2.2em; height: 1.2em; cursor: pointer;">
                <label class="form-check-label fw-bold text-danger" for="suspiciousSwitch" style="cursor: pointer; font-size: 14px;"><i class="fa-solid fa-triangle-exclamation me-1"></i> Logs Suspects Uniquement</label>
            </div>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn premium-btn premium-btn-primary px-3 flex-grow-1"><i class="fa-solid fa-filter me-1"></i>Filtrer</button>
            @if($search || $ecole_id || $suspiciousOnly)
                <a href="{{ route('super-admin.logs') }}" class="btn btn-outline-secondary rounded-pill px-3 d-flex align-items-center justify-content-center" title="Réinitialiser"><i class="fa-solid fa-arrow-rotate-left"></i></a>
            @endif
        </div>
    </form>

    <!-- Table of Logs -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="table-light">
                    <th class="fw-bold py-3" style="width: 15%;">Date & Heure</th>
                    <th class="fw-bold py-3" style="width: 20%;">Établissement</th>
                    <th class="fw-bold py-3" style="width: 20%;">Utilisateur</th>
                    <th class="fw-bold py-3" style="width: 30%;">Action / Événement</th>
                    <th class="fw-bold py-3" style="width: 15%;">Métadonnées</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    @php
                        $action = strtolower($log->action);
                        $suspiciousKeywords = ['refusé', 'refuse', 'interdit', 'échouée', 'echouee', 'suspect', 'tentative', 'supprim', 'purge', 'force', 'invalide', 'erreur', 'bloqué', 'bloque', 'hack', 'attack', 'fail'];
                        $isSuspicious = false;
                        foreach ($suspiciousKeywords as $keyword) {
                            if (str_contains($action, $keyword)) {
                                $isSuspicious = true;
                                break;
                            }
                        }
                    @endphp
                    <tr class="{{ $isSuspicious ? 'table-danger-subtle' : '' }}" @if($isSuspicious) style="background-color: #fef2f2 !important;" @endif>
                        <td class="small text-muted font-monospace">
                            {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}
                        </td>
                        <td>
                            @if($log->ecole)
                                <div class="fw-bold text-dark" style="font-size: 14.5px;">{{ $log->ecole->name }}</div>
                                <small class="text-muted">ID: {{ $log->ecole_id }}</small>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded small fw-bold">Système central</span>
                            @endif
                        </td>
                        <td>
                            @if($log->user)
                                <div class="fw-bold text-dark">{{ $log->user->name }}</div>
                                <span class="badge bg-light text-secondary font-monospace text-uppercase" style="font-size: 9px; font-weight: 700;">{{ $log->user->role }} ({{ $log->user->username }})</span>
                            @else
                                <span class="text-muted font-italic small">Système</span>
                            @endif
                        </td>
                        <td>
                            @if($isSuspicious)
                                <div class="d-flex align-items-start gap-2 py-1">
                                    <i class="fa-solid fa-triangle-exclamation text-danger fs-5 mt-1"></i>
                                    <div>
                                        <span class="text-danger fw-bold lh-base" style="font-size: 14px;">{{ $log->action }}</span>
                                        <span class="badge bg-danger text-white rounded-pill px-2 py-0.5 ms-2 font-monospace" style="font-size: 9px; font-weight: 800;">SUSPECT</span>
                                    </div>
                                </div>
                            @else
                                <span class="text-dark lh-base" style="font-size: 14px;">{{ $log->action }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="small mb-1 font-monospace text-secondary"><i class="fa-solid fa-network-wired text-muted me-2"></i>{{ $log->ip_address ?? 'N/A' }}</div>
                            @if($log->location)
                                <div class="small text-secondary"><i class="fa-solid fa-location-dot text-danger me-2"></i>{{ $log->location }}</div>
                            @endif
                            @if($log->device)
                                <div class="small text-muted text-truncate mt-1" style="max-width: 180px;" title="{{ $log->device }}"><i class="fa-solid fa-laptop text-muted me-2"></i>{{ Str::limit($log->device, 25) }}</div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-list-check fs-2 mb-3"></i>
                            <p class="mb-0">Aucun log enregistré ne correspond aux critères.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $logs->links() }}
    </div>
</div>
@endsection
