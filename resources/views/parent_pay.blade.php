<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Scolaire en Ligne - OptiSchool</title>
    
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
                        <i class="fa-solid fa-hand-holding-dollar text-primary fs-1 mb-2"></i>
                        <h2 class="fw-bold text-dark">Paiement Scolaire</h2>
                        <p class="text-muted small">Règlement pour l'établissement <strong>{{ $paymentData['school_name'] }}</strong></p>
                    </div>

                    <div class="bg-light rounded-4 p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small">Élève</span>
                            <span class="fw-bold">{{ $paymentData['student_name'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small">Type de Frais</span>
                            <span class="fw-bold text-primary">{{ $paymentData['type_paiement_libelle'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small">Parent</span>
                            <span class="fw-bold">{{ $paymentData['parent_name'] }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-secondary small fw-bold">Montant à régler</span>
                            <span class="fw-bold text-success font-monospace fs-4">{{ number_format($paymentData['amount'], 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 rounded-4 mb-4 small">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        Ce paiement sera directement versé sur le compte FedaPay officiel de l'école.
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <button id="pay-btn" class="btn premium-btn premium-btn-primary py-3">
                            <i class="fa-solid fa-credit-card me-2"></i>Confirmer & Régler
                        </button>
                        
                        <a href="{{ route('dashboard') }}" class="text-center text-decoration-none text-muted small mt-2">
                            <i class="fa-solid fa-xmark me-1"></i> Annuler le paiement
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
                amount: {{ $paymentData['amount'] }},
                description: 'Paiement {{ $paymentData["type_paiement_libelle"] }} - {{ $paymentData["student_name"] }}',
                callback_url: '{{ route("parent.payment.callback") }}?ref_insc={{ $paymentData["inscription_id"] }}&ref_type={{ $paymentData["type_paiement_id"] }}&amount={{ $paymentData["amount"] }}'
            },
            customer: {
                firstname: '{{ $paymentData["parent_name"] }}',
                email: '{{ $paymentData["parent_email"] }}',
                phone_number: {
                    number: '{{ $paymentData["parent_phone"] }}',
                    country: 'BJ'
                }
            },
            onComplete: function(resp) {
                if (resp.reason === 'CHECKOUT COMPLETE') {
                    const transactionId = resp.transaction.id;
                    window.location.href = '{{ route("parent.payment.callback") }}?ref_insc={{ $paymentData["inscription_id"] }}&ref_type={{ $paymentData["type_paiement_id"] }}&amount={{ $paymentData["amount"] }}&id=' + transactionId;
                }
            }
        });
    </script>
</body>
</html>
