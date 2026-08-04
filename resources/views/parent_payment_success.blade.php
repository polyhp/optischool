<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Réussi - OptiSchool</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link href="{{ asset('css/premium.css') }}" rel="stylesheet">
    
    <style>
        .success-checkmark {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes popIn {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="external-body">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                
                <div class="card external-card p-4 p-md-5 border-0 shadow-lg rounded-4">
                    <!-- Animation Succès -->
                    <div class="text-center mb-4">
                        <div class="success-checkmark mb-3">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <h2 class="fw-bold text-success">Paiement Validé avec Succès !</h2>
                        <p class="text-muted">Votre transaction FedaPay a été enregistrée et créditée.</p>
                    </div>

                    <!-- Détails du Reçu -->
                    <div class="row g-4 mb-4">
                        <div class="col-12 col-md-6">
                            <div class="p-4 rounded-4 bg-light h-100 border">
                                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-file-invoice-dollar me-2 text-primary"></i>Reçu de Transaction</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-secondary small">Réf FedaPay :</span>
                                    <span class="font-monospace fw-bold">{{ $payment->fedapay_transaction_id }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-secondary small">Date & Heure :</span>
                                    <span class="small fw-bold">{{ now()->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-secondary small">Montant payé :</span>
                                    <span class="fw-bold text-success font-monospace">{{ number_format($payment->MontantPaye, 0, ',', ' ') }} FCFA</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-secondary small">Frais payés :</span>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">{{ $payment->typePaiement->LibelleTypePaiement ?? 'Scolarité' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="p-4 rounded-4 bg-light h-100 border">
                                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-graduation-cap me-2 text-primary"></i>Élève & Établissement</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-secondary small">Élève :</span>
                                    <span class="fw-bold">{{ $inscription->apprenant->NomApprenant }} {{ $inscription->apprenant->PrenomApprenant }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-secondary small">Classe :</span>
                                    <span class="fw-bold">{{ $inscription->classe->LibelleClasse ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-secondary small">École :</span>
                                    <span class="fw-bold">{{ $inscription->ecole->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ventilation des Tranches (Uniquement pour Scolarité) -->
                    @if($trancheStates && count($trancheStates) > 0)
                        <div class="p-4 border rounded-4 bg-light mb-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Suivi des Tranches de Scolarité</h6>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle bg-white rounded-3 overflow-hidden border">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="fw-bold small text-secondary">Tranche</th>
                                            <th class="fw-bold small text-secondary">Date limite</th>
                                            <th class="fw-bold small text-secondary">Montant</th>
                                            <th class="fw-bold small text-secondary">Payé</th>
                                            <th class="fw-bold small text-secondary text-end">Reste dû</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($trancheStates as $tranche)
                                            <tr>
                                                <td class="fw-bold small text-dark">{{ $tranche['libelle'] }}</td>
                                                <td class="small font-monospace">{{ \Carbon\Carbon::parse($tranche['date_limite'])->format('d/m/Y') }}</td>
                                                <td class="font-monospace text-secondary">{{ number_format($tranche['montant'], 0, ',', ' ') }} FCFA</td>
                                                <td class="font-monospace text-success fw-bold">{{ number_format($tranche['paye'], 0, ',', ' ') }} FCFA</td>
                                                <td class="font-monospace text-end">
                                                    @if($tranche['reste'] == 0)
                                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold">Soldée</span>
                                                    @else
                                                        <span class="fw-bold text-danger">{{ number_format($tranche['reste'], 0, ',', ' ') }} FCFA</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Récapitulatif des Soldes Financiers -->
                    <div class="p-4 rounded-4 text-white bg-dark bg-gradient mb-4 shadow-sm">
                        <div class="row g-3 text-center">
                            <div class="col-6 border-end border-secondary">
                                <span class="small opacity-75">Reste sur la Tranche Active</span>
                                <h3 class="fw-bold font-monospace mt-1 mb-0 text-warning">
                                    {{ number_format($balance->reste_tranche ?? 0, 0, ',', ' ') }} <span class="fs-6">FCFA</span>
                                </h3>
                            </div>
                            <div class="col-6">
                                <span class="small opacity-75">Solde Global Scolarité Restant</span>
                                <h3 class="fw-bold font-monospace mt-1 mb-0 text-white">
                                    {{ number_format($balance->reste_total ?? 0, 0, ',', ' ') }} <span class="fs-6">FCFA</span>
                                </h3>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="text-center mt-4">
                        <a href="{{ route('dashboard') }}" class="btn premium-btn premium-btn-primary px-5 py-3 rounded-pill shadow-sm">
                            <i class="fa-solid fa-home me-2"></i>Retour au Tableau de Bord
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
