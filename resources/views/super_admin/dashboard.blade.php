@extends('layouts.app')

@section('title', 'Tableau de Bord Super-Administrateur - OptiSchool')
@section('page-title', 'Tableau de Bord SaaS')

@section('content')
<!-- Hero Welcome Section -->
<div class="p-4 p-md-5 mb-5 rounded-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: white; box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.2);">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-shield-halved me-2 text-warning"></i>Console de Super-Administration</h3>
            <p class="text-white-50 mb-0">Surveillance en temps réel de l'infrastructure, de l'état des abonnements et de la sécurité multi-locataire d'OptiSchool.</p>
        </div>
        <div>
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-signal me-1"></i> Système : Opérationnel</span>
        </div>
    </div>
</div>

<!-- KPI Section -->
<div class="row g-4 mb-5">
    <!-- Stat 1: Total Revenue -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow rounded-4 p-4 h-100" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: white; position: relative; overflow: hidden;">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="rounded-3 p-3" style="background: rgba(255, 255, 255, 0.1);">
                    <i class="fa-solid fa-crown text-warning fs-3"></i>
                </div>
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">Revenu SaaS</span>
            </div>
            <h6 class="text-white-50 fw-semibold text-uppercase small mb-2">Revenus SaaS Estimés</h6>
            <h2 class="fw-bold mb-1" style="font-size: 2.2rem; letter-spacing: -1px;">{{ number_format($totalRevenue, 0, ',', ' ') }} <span style="font-size: 1.2rem;">FCFA</span></h2>
            <div class="text-white-50 small mt-3 pt-2 border-top border-secondary-subtle">
                <i class="fa-solid fa-circle-info me-1"></i> Estimation basée sur les écoles abonnées Premium.
            </div>
        </div>
    </div>

    <!-- Stat 2: Total Schools -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow rounded-4 p-4 h-100" style="background: white; border: 1px solid #e2e8f0 !important;">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                    <i class="fa-solid fa-school fs-3"></i>
                </div>
                <div class="d-flex gap-1">
                    <span class="badge bg-success-subtle text-success fw-bold px-2 py-1.5 rounded-pill">{{ $activeSchools }} Actives</span>
                    <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-1.5 rounded-pill">{{ $suspendedSchools }} Suspendues</span>
                </div>
            </div>
            <h6 class="text-secondary fw-semibold text-uppercase small mb-2">Écoles Enregistrées</h6>
            <h2 class="fw-bold text-dark mb-1" style="font-size: 2.2rem; letter-spacing: -1px;">{{ $totalSchools }}</h2>
            <div class="text-muted small mt-3 pt-2 border-top">
                <i class="fa-solid fa-arrows-spin me-1"></i> Totalité des établissements scolaires gérés.
            </div>
        </div>
    </div>

    <!-- Stat 3: Total Users -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow rounded-4 p-4 h-100" style="background: white; border: 1px solid #e2e8f0 !important;">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="rounded-3 p-3 bg-info-subtle text-info">
                    <i class="fa-solid fa-users fs-3"></i>
                </div>
                <span class="badge bg-info-subtle text-info fw-bold px-3 py-2 rounded-pill">Total Comptes</span>
            </div>
            <h6 class="text-secondary fw-semibold text-uppercase small mb-2">Comptes Utilisateurs</h6>
            <h2 class="fw-bold text-dark mb-1" style="font-size: 2.2rem; letter-spacing: -1px;">{{ $totalUsers }}</h2>
            <div class="text-muted small mt-3 pt-2 border-top">
                <i class="fa-solid fa-user-shield me-1"></i> Rôles administrateurs, employés et parents.
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <!-- Travel Anomalies / Impossible Travel -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow rounded-4 p-4 h-100" style="background: white; border: 1px solid #e2e8f0 !important;">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-plane-departure text-warning me-2"></i>Déplacements Suspects (IP)</h5>
                    <p class="text-muted small mb-0">Changements rapides de localisation géographique.</p>
                </div>
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill small">Seuil : &lt; 60 min</span>
            </div>

            @if(count($travelAlerts) > 0)
                <div class="d-flex flex-column gap-3">
                    @foreach($travelAlerts as $alert)
                        <div class="p-3 rounded-3 border-start border-warning bg-light" style="border-left-width: 5px !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark">{{ $alert['user']->name ?? 'Utilisateur Inconnu' }}</span>
                                <span class="badge bg-warning-subtle text-warning fw-semibold px-2 py-1 rounded small"><i class="fa-solid fa-clock me-1"></i>{{ $alert['time_diff'] }} min</span>
                            </div>
                            <div class="small text-muted mb-2">
                                <strong>École :</strong> {{ $alert['school']->name ?? 'N/A' }} | <strong>Rôle :</strong> {{ $alert['user']->role ?? 'N/A' }}
                            </div>
                            <div class="small bg-white p-2 rounded-3 border d-flex flex-column gap-1">
                                <div class="d-flex align-items-center justify-content-between text-secondary">
                                    <span>IP 1 : <code>{{ $alert['ip1'] }}</code></span>
                                    <span class="fw-semibold">({{ $alert['loc1'] }})</span>
                                </div>
                                <div class="text-center py-1">
                                    <i class="fa-solid fa-arrow-down text-muted"></i>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-secondary">
                                    <span>IP 2 : <code>{{ $alert['ip2'] }}</code></span>
                                    <span class="fw-semibold">({{ $alert['loc2'] }})</span>
                                </div>
                            </div>
                            <div class="text-end text-muted small mt-2">
                                <i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($alert['date'])->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <div class="rounded-circle p-4 bg-success-subtle text-success d-inline-block mb-3">
                        <i class="fa-solid fa-shield-check fs-2"></i>
                    </div>
                    <p class="text-muted fw-medium">Aucun changement d'adresse IP anormal détecté au cours des dernières 72 heures.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Suspicious Logs -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow rounded-4 p-4 h-100" style="background: white; border: 1px solid #e2e8f0 !important;">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>Activités Critiques Flagged</h5>
                    <p class="text-muted small mb-0">Tentatives d'accès ou d'actions potentiellement suspectes.</p>
                </div>
                <a href="{{ route('super-admin.logs', ['suspicious' => 1]) }}" class="btn btn-sm btn-outline-danger px-3 rounded-pill fw-bold">Tout voir</a>
            </div>

            @if($suspiciousLogs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="table-light">
                                <th class="small fw-bold">Surveillé</th>
                                <th class="small fw-bold">Alerte Action</th>
                                <th class="small fw-bold">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suspiciousLogs as $log)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $log->user->name ?? 'Système' }}</div>
                                        <small class="text-muted">{{ $log->ecole->name ?? 'Hors école' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger-subtle text-danger text-wrap text-start d-block p-2 lh-base" style="font-size: 11px; max-width: 250px;">
                                            {{ $log->action }}
                                        </span>
                                        <small class="text-muted d-block mt-1 font-monospace"><i class="fa-solid fa-network-wired me-1"></i>{{ $log->ip_address }}</small>
                                    </td>
                                    <td class="small text-muted">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="rounded-circle p-4 bg-success-subtle text-success d-inline-block mb-3">
                        <i class="fa-solid fa-circle-check fs-2"></i>
                    </div>
                    <p class="text-muted fw-medium">Aucune activité critique ou suspecte détectée récemment.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- General Recent Activities -->
<div class="card border-0 shadow rounded-4 p-4 mb-4" style="background: white; border: 1px solid #e2e8f0 !important;">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Journal Système Général</h5>
            <p class="text-muted small mb-0">Derniers événements enregistrés sur l'ensemble de la plateforme SaaS.</p>
        </div>
        <a href="{{ route('super-admin.logs') }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill fw-bold">Historique complet</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="table-light">
                    <th class="small fw-bold py-3">Date</th>
                    <th class="small fw-bold py-3">Établissement</th>
                    <th class="small fw-bold py-3">Utilisateur</th>
                    <th class="small fw-bold py-3">Action</th>
                    <th class="small fw-bold py-3">Réseau & IP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentLogsList as $log)
                    <tr>
                        <td class="small text-muted">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                        <td>
                            <span class="fw-bold text-dark">{{ $log->ecole->name ?? 'Système Central' }}</span>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $log->user->name ?? 'Système' }}</div>
                            <span class="badge bg-secondary-subtle text-secondary text-uppercase rounded-pill" style="font-size: 9px; font-weight: 700;">{{ $log->user->role ?? 'robot' }}</span>
                        </td>
                        <td>
                            <div class="text-dark py-1" style="max-width: 400px; font-size: 13.5px; line-height: 1.4;">{{ $log->action }}</div>
                        </td>
                        <td>
                            <div class="font-monospace text-secondary" style="font-size: 12px;">{{ $log->ip_address }}</div>
                            @if($log->location)
                                <div class="small text-muted mt-1"><i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $log->location }}</div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
