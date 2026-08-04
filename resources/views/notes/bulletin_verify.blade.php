<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification du bulletin — OptiSchool</title>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link href="{{ asset('css/premium.css') }}" rel="stylesheet">
</head>
<body class="external-body">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card external-card p-4 p-md-5 text-center">
                    <div class="mb-3">
                        @if($valid)
                            <i class="fa-solid fa-shield-check text-success" style="font-size: 3rem;"></i>
                        @else
                            <i class="fa-solid fa-shield-xmark text-danger" style="font-size: 3rem;"></i>
                        @endif
                    </div>
                    <h2 class="fw-bold mb-2">{{ $valid ? 'Bulletin authentique' : 'Bulletin invalide' }}</h2>
                    <p class="text-secondary">{{ $message }}</p>

                    @if($valid && isset($student))
                        <div class="alert alert-light border rounded-4 text-start mt-4 mb-0">
                            <div><strong>Élève :</strong> {{ $student->NomApprenant }} {{ $student->PrenomApprenant }}</div>
                            <div><strong>Classe :</strong> {{ $classe->LibelleClasse ?? '—' }}</div>
                            <div><strong>Établissement :</strong> {{ $ecole->name ?? '—' }}</div>
                            @if(isset($generalAverage) && $generalAverage !== null)
                                <div><strong>Moyenne générale :</strong> {{ number_format($generalAverage, 2) }} / 20</div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
