@extends('layouts.app')

@slot('title', 'Tableau de bord')

@section('page-title', 'Tableau de bord')

@section('content')
<div class="row g-4 mb-4">
    <!-- Stat Card 1 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card premium-card border-0">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-semibold d-block mb-1">Total Apprenants</span>
                    <h3 class="fw-bold mb-0 text-dark" style="font-size: 28px;">{{ $totalApprenants }}</h3>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(59, 130, 246, 0.1);">
                    <i class="fa-solid fa-user-graduate text-primary fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card premium-card border-0">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-semibold d-block mb-1">Classes Actives</span>
                    <h3 class="fw-bold mb-0 text-dark" style="font-size: 28px;">{{ $totalClasses }}</h3>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(139, 92, 246, 0.1);">
                    <i class="fa-solid fa-school text-purple fs-4" style="color: #8b5cf6;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card premium-card border-0">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-semibold d-block mb-1">Inscrits ({{ $currentYearLibelle }})</span>
                    <h3 class="fw-bold mb-0 text-dark" style="font-size: 28px;">{{ $totalInscriptions }}</h3>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-id-card text-success fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card premium-card border-0">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-semibold d-block mb-1">Recettes ({{ $currentYearLibelle }})</span>
                    <h3 class="fw-bold mb-0 text-dark" style="font-size: 28px;">{{ number_format($totalPaiements, 0, ',', ' ') }} FCFA</h3>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(245, 158, 11, 0.1);">
                    <i class="fa-solid fa-money-bill-wave text-warning fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Payments -->
    <div class="col-12 col-lg-8">
        <div class="card premium-card border-0">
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

    <!-- Quick Actions -->
    <div class="col-12 col-lg-4">
        <div class="card premium-card border-0 h-100">
            <div class="premium-card-header">
                <span><i class="fa-solid fa-bolt me-2"></i>Actions Rapides</span>
            </div>
            <div class="card-body p-4 d-flex flex-column gap-3">
                <a href="{{ url('/apprenants') }}" class="btn btn-outline-primary d-flex align-items-center gap-3 p-3 text-start border-2 rounded-4" style="transition: all 0.2s;">
                    <div class="rounded-circle bg-primary-subtle p-2 text-primary">
                        <i class="fa-solid fa-user-plus fs-5"></i>
                    </div>
                    <div>
                        <span class="fw-bold d-block text-dark">Nouvel Apprenant</span>
                        <small class="text-muted">Inscrire un élève et ses parents</small>
                    </div>
                </a>

                <a href="{{ url('/paiements') }}" class="btn btn-outline-success d-flex align-items-center gap-3 p-3 text-start border-2 rounded-4" style="transition: all 0.2s;">
                    <div class="rounded-circle bg-success-subtle p-2 text-success">
                        <i class="fa-solid fa-cash-register fs-5"></i>
                    </div>
                    <div>
                        <span class="fw-bold d-block text-dark">Enregistrer un Paiement</span>
                        <small class="text-muted">Enregistrer les frais de scolarité</small>
                    </div>
                </a>

                <a href="{{ url('/presences') }}" class="btn btn-outline-info d-flex align-items-center gap-3 p-3 text-start border-2 rounded-4" style="transition: all 0.2s;">
                    <div class="rounded-circle bg-info-subtle p-2 text-info">
                        <i class="fa-solid fa-clipboard-user fs-5"></i>
                    </div>
                    <div>
                        <span class="fw-bold d-block text-dark">Faire l'Appel</span>
                        <small class="text-muted">Marquer les absences d'aujourd'hui</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
