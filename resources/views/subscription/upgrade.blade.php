@extends('layouts.app')

@section('title', 'Passer en Premium')

@section('page-title', 'Abonnement Premium')

@section('content')
<div class="row justify-content-center animate-fade-in">
    <div class="col-12 col-xl-10">
        <div class="card premium-card border-0 bg-white overflow-hidden shadow-sm">
            <div class="premium-card-header bg-primary text-white py-3 px-4 d-flex align-items-center justify-content-between">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-crown me-2"></i>Passer en Premium</span>
                @if(isset($subscription['premium_ends_at']) && $subscription['premium_ends_at'])
                    <span class="badge bg-light text-primary rounded-pill px-3 py-1 fw-bold">
                        Expire le : {{ \Carbon\Carbon::parse($subscription['premium_ends_at'])->format('d/m/Y') }}
                    </span>
                @endif
            </div>
            
            <div class="card-body p-4 p-md-5">
                @if($subscription['is_premium'])
                    <div class="alert alert-success border-0 rounded-4 mb-5 p-3 d-flex align-items-center gap-3">
                        <i class="fa-solid fa-circle-check fs-3 text-success"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Votre établissement est Premium</h6>
                            <p class="mb-0 small text-secondary">
                                Votre abonnement est actif et valide jusqu'au <strong>{{ \Carbon\Carbon::parse($subscription['premium_ends_at'])->format('d/m/Y') }}</strong>. Vous pouvez étendre votre abonnement à tout moment en choisissant l'une des formules ci-dessous.
                            </p>
                        </div>
                    </div>
                @elseif($subscription['is_trial_expired'])
                    <div class="alert alert-danger border-0 rounded-4 mb-4">
                        <i class="fa-solid fa-clock me-2"></i>
                        Votre essai gratuit de {{ config('opticlass.trial_days') }} jours est terminé. Passez en Premium pour continuer à utiliser OptiSchool.
                    </div>
                @elseif($subscription['has_reached_apprenant_limit'])
                    <div class="alert alert-warning border-0 rounded-4 mb-4">
                        <i class="fa-solid fa-users me-2"></i>
                        Vous avez atteint la limite de {{ $subscription['apprenants_limit'] }} apprenants en essai gratuit.
                    </div>
                @else
                    <div class="alert alert-info border-0 rounded-4 mb-4">
                        <i class="fa-solid fa-gift me-2"></i>
                        Vous êtes en essai gratuit — il vous reste <strong>{{ $subscription['trial_days_remaining'] }} jour{{ $subscription['trial_days_remaining'] > 1 ? 's' : '' }}</strong>
                        et <strong>{{ $subscription['apprenants_remaining'] }} place{{ $subscription['apprenants_remaining'] > 1 ? 's' : '' }}</strong> apprenant{{ $subscription['apprenants_remaining'] > 1 ? 's' : '' }}.
                    </div>
                @endif

                <div class="text-center mb-5">
                    <h3 class="fw-bold text-dark mb-2">Choisissez votre formule Premium</h3>
                    <p class="text-muted">Débloquez l'accès illimité, le support prioritaire et toutes les fonctionnalités avancées d'OptiSchool.</p>
                </div>

                <!-- Plan Cards -->
                <div class="row g-4 mb-5 justify-content-center">
                    
                    <!-- 1 Year -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 border rounded-4 p-4 text-center plan-card transition-all d-flex flex-column justify-content-between position-relative">
                            <div>
                                <div class="plan-icon mb-3">
                                    <i class="fa-solid fa-calendar text-secondary fs-1"></i>
                                </div>
                                <h4 class="fw-bold text-dark mb-1">1 An</h4>
                                <p class="text-muted small mb-3">Idéal pour débuter</p>
                                <div class="fs-2 fw-bold text-primary font-monospace mb-4">
                                    20 000 <span class="fs-6 text-muted">F</span>
                                </div>
                                <ul class="list-unstyled text-start small text-secondary mb-4 d-flex flex-column gap-2 border-top pt-3">
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Apprenants illimités</li>
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Accès complet 12 mois</li>
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Support client</li>
                                </ul>
                            </div>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('subscription.pay') }}?plan=1_year" class="btn btn-outline-primary rounded-pill w-100 py-2">
                                    Choisir ce plan
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- 2 Years -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 border rounded-4 p-4 text-center plan-card transition-all d-flex flex-column justify-content-between position-relative">
                            <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-success px-3 py-1 font-monospace">
                                ÉCONOMIQUE
                            </span>
                            <div>
                                <div class="plan-icon mb-3 mt-1">
                                    <i class="fa-solid fa-calendar-days text-success fs-1"></i>
                                </div>
                                <h4 class="fw-bold text-dark mb-1">2 Ans</h4>
                                <p class="text-muted small mb-3">Économisez 5 000 FCFA</p>
                                <div class="fs-2 fw-bold text-primary font-monospace mb-4">
                                    35 000 <span class="fs-6 text-muted">F</span>
                                </div>
                                <ul class="list-unstyled text-start small text-secondary mb-4 d-flex flex-column gap-2 border-top pt-3">
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Apprenants illimités</li>
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Accès complet 24 mois</li>
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Support prioritaire</li>
                                </ul>
                            </div>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('subscription.pay') }}?plan=2_years" class="btn btn-outline-primary rounded-pill w-100 py-2">
                                    Choisir ce plan
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- 3 Years -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 border-primary border-2 rounded-4 p-4 text-center plan-card transition-all d-flex flex-column justify-content-between position-relative bg-light-subtle shadow-sm">
                            <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-primary px-3 py-1 font-monospace">
                                POPULAIRE
                            </span>
                            <div>
                                <div class="plan-icon mb-3 mt-1">
                                    <i class="fa-solid fa-crown text-primary fs-1"></i>
                                </div>
                                <h4 class="fw-bold text-dark mb-1">3 Ans</h4>
                                <p class="text-muted small mb-3">Économisez 10 000 FCFA</p>
                                <div class="fs-2 fw-bold text-primary font-monospace mb-4">
                                    50 000 <span class="fs-6 text-muted">F</span>
                                </div>
                                <ul class="list-unstyled text-start small text-secondary mb-4 d-flex flex-column gap-2 border-top pt-3">
                                    <li><i class="fa-solidfa-check text-success me-2"></i>Apprenants illimités</li>
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Accès complet 36 mois</li>
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Support VIP 24/7</li>
                                </ul>
                            </div>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('subscription.pay') }}?plan=3_years" class="btn btn-primary rounded-pill w-100 py-2 shadow-sm">
                                    Choisir ce plan
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- 5 Years -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 border rounded-4 p-4 text-center plan-card transition-all d-flex flex-column justify-content-between position-relative">
                            <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger px-3 py-1 font-monospace">
                                SUPER OFFRE
                            </span>
                            <div>
                                <div class="plan-icon mb-3 mt-1">
                                    <i class="fa-solid fa-gem text-danger fs-1"></i>
                                </div>
                                <h4 class="fw-bold text-dark mb-1">5 Ans</h4>
                                <p class="text-muted small mb-3">Économisez 20 000 FCFA</p>
                                <div class="fs-2 fw-bold text-primary font-monospace mb-4">
                                    80 000 <span class="fs-6 text-muted">F</span>
                                </div>
                                <ul class="list-unstyled text-start small text-secondary mb-4 d-flex flex-column gap-2 border-top pt-3">
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Apprenants illimités</li>
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Accès complet 60 mois</li>
                                    <li><i class="fa-solid fa-check text-success me-2"></i>Mises à jour gratuites</li>
                                </ul>
                            </div>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('subscription.pay') }}?plan=5_years" class="btn btn-outline-primary rounded-pill w-100 py-2">
                                    Choisir ce plan
                                </a>
                            @endif
                        </div>
                    </div>

                </div>

                @if(Auth::user()->role !== 'admin')
                    <div class="alert alert-secondary border-0 rounded-4 mb-0 text-center">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        Seul l'administrateur de l'établissement peut effectuer le paiement Premium.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.plan-card:hover {
    transform: translateY(-8px);
    border-color: #1e3a8a !important;
    box-shadow: 0 10px 25px rgba(30, 58, 138, 0.08) !important;
}
.transition-all {
    transition: all 0.3s ease-in-out;
}
</style>
@endsection
