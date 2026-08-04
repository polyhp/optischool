<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin — {{ $student->NomApprenant }} {{ $student->PrenomApprenant }}</title>
    @include('notes.partials.bulletin_styles')
    <style>
        body {
            margin: 0;
            padding: 24px;
            background: #f1f5f9;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="no-print text-center mb-3" style="font-family: sans-serif;">
        <button type="button" onclick="window.print()" class="btn" style="background:#1e3a8a;color:#fff;border:none;padding:10px 20px;border-radius:8px;cursor:pointer;font-weight:bold;">
            Imprimer ce bulletin
        </button>
    </div>
    @include('notes.partials.bulletin_body')
    @if(request()->boolean('print'))
    <script>window.addEventListener('load', function () { window.print(); });</script>
    @endif
</body>
</html>
