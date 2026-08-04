<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification du reçu — OptiSchool</title>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link href="{{ asset('css/premium.css') }}" rel="stylesheet">
</head>
<body class="external-body">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card external-card p-4 p-md-5 text-center shadow-lg border-0 rounded-4">
                    <div class="mb-3">
                        @if($valid)
                            <i class="fa-solid fa-circle-check text-success" style="font-size: 3.5rem;"></i>
                        @else
                            <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 3.5rem;"></i>
                        @endif
                    </div>
                    <h2 class="fw-bold mb-2 text-dark">{{ $valid ? 'Reçu de paiement authentique' : 'Reçu invalide' }}</h2>
                    <p class="text-secondary small">{{ $message }}</p>

                    @if($valid && isset($student))
                        <div class="alert alert-light border rounded-4 text-start mt-4 mb-0 p-4">
                            <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">
                                <i class="fa-solid fa-file-invoice me-2"></i>Détails de la transaction
                            </h5>
                            
                            <div class="row g-2 small text-dark">
                                <div class="col-sm-5 fw-bold text-secondary">N° Reçu :</div>
                                <div class="col-sm-7 font-monospace">REC-{{ date('Y') }}-{{ str_pad($payment->IdPaiement, 5, '0', STR_PAD_LEFT) }}</div>

                                <div class="col-sm-5 fw-bold text-secondary">Élève :</div>
                                <div class="col-sm-7 fw-bold">{{ $student->NomApprenant }} {{ $student->PrenomApprenant }}</div>

                                <div class="col-sm-5 fw-bold text-secondary">Classe :</div>
                                <div class="col-sm-7">{{ $classe->LibelleClasse ?? '—' }}</div>

                                <div class="col-sm-5 fw-bold text-secondary">Établissement :</div>
                                <div class="col-sm-7">{{ $ecole->name ?? $ecole->NomEcole ?? '—' }}</div>

                                <div class="col-sm-5 fw-bold text-secondary">Année Scolaire :</div>
                                <div class="col-sm-7">{{ $anneeScolaire->LibelleAnneeScolaire ?? '—' }}</div>

                                <div class="col-sm-5 fw-bold text-secondary">Date de saisie :</div>
                                <div class="col-sm-7">{{ $dateSaisie }}</div>

                                <div class="col-sm-5 fw-bold text-secondary">Date effective :</div>
                                <div class="col-sm-7">{{ $datePaiement }}</div>
                            </div>

                            <h5 class="fw-bold text-primary mt-4 mb-3 border-bottom pb-2">
                                <i class="fa-solid fa-list-check me-2"></i>Frais réglés
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-sm table-borderless mb-0 small">
                                    <thead>
                                        <tr class="text-secondary border-bottom">
                                            <th>Type de frais</th>
                                            <th class="text-end">Montant versé</th>
                                            <th class="text-end">Reste</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $totalPaye = 0; @endphp
                                        @foreach($payments as $p)
                                            @php $totalPaye += $p->MontantPaye; @endphp
                                            <tr>
                                                <td class="fw-medium text-dark">{{ $p->typePaiement->LibelleTypePaiement ?? '—' }}</td>
                                                <td class="text-end fw-bold font-monospace text-success">{{ number_format($p->MontantPaye, 0, ',', ' ') }} F</td>
                                                <td class="text-end font-monospace text-danger">{{ number_format($remainingBalances[$p->IdTypePaiement] ?? 0, 0, ',', ' ') }} F</td>
                                            </tr>
                                        @endforeach
                                        <tr class="border-top fw-bold text-dark" style="font-size: 13px;">
                                            <td>Total réglé :</td>
                                            <td class="text-end font-monospace text-primary" colspan="2">{{ number_format($totalPaye, 0, ',', ' ') }} FCFA</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
