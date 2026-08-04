<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Premium - OptiSchool</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link href="{{ asset('css/premium.css') }}" rel="stylesheet">
</head>
<body class="external-body">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6 d-flex justify-content-center">
                
                <div class="card external-card setup-width p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-crown text-primary fs-1 mb-2"></i>
                        <h2 class="fw-bold text-dark">Abonnement Premium</h2>
                        <p class="text-muted small">Activation Premium pour l'école <strong>{{ $subData['school_name'] }}</strong></p>
                    </div>

                    <div class="bg-light rounded-4 p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small">Produit</span>
                            <span class="fw-bold">OptiSchool Premium - {{ $subData['plan_label'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small">Titulaire</span>
                            <span class="fw-bold">{{ $subData['admin_name'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small">Email</span>
                            <span class="fw-bold text-truncate" style="max-width: 200px;">{{ $subData['admin_email'] }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-secondary small fw-bold">Montant à payer</span>
                            <span class="fw-bold text-primary font-monospace fs-4">{{ number_format($premiumPrice, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>

                    <ul class="list-unstyled small text-secondary mb-4 d-flex flex-column gap-1">
                        <li><i class="fa-solid fa-check text-success me-2"></i>Apprenants illimités</li>
                        <li><i class="fa-solid fa-check text-success me-2"></i>Validité : {{ $subData['plan_label'] }}</li>
                        <li><i class="fa-solid fa-check text-success me-2"></i>Toutes les fonctionnalités débloquées</li>
                    </ul>

                    <div class="d-flex flex-column gap-3">
                        <button id="pay-btn" class="btn premium-btn premium-btn-primary">
                            <i class="fa-solid fa-credit-card me-2"></i>Payer {{ number_format($premiumPrice, 0, ',', ' ') }} FCFA
                        </button>
                        
                        <a href="{{ route('subscription.upgrade') }}" class="text-center text-decoration-none text-muted small mt-2">
                            <i class="fa-solid fa-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.fedapay.com/checkout.js?v=1.1.7"></script>
    <script>
        FedaPay.init('#pay-btn', {
            public_key: '{{ $publicKey }}',
            transaction: {
                amount: {{ $premiumPrice }},
                description: 'Abonnement Premium OptiSchool - {{ $subData["school_name"] }} - {{ $subData["plan_label"] }}',
                callback_url: '{{ route("subscription.callback") }}?ref={{ $subData["school_id"] }}&plan={{ $subData["plan"] }}'
            },
            customer: {
                firstname: '{{ $subData["admin_name"] }}',
                email: '{{ $subData["admin_email"] }}',
                phone_number: {
                    number: '{{ $subData["admin_phone"] ?? "90000000" }}',
                    country: 'BJ'
                }
            },
            onComplete: function(resp) {
                if (resp.reason === 'CHECKOUT COMPLETE') {
                    const transactionId = resp.transaction.id;
                    window.location.href = '{{ route("subscription.callback") }}?ref={{ $subData["school_id"] }}&plan={{ $subData["plan"] }}&id=' + transactionId;
                }
            }
        });
    </script>
</body>
</html>
