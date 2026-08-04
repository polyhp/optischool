<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bulletin — {{ $student->NomApprenant }} {{ $student->PrenomApprenant }}</title>
    @include('notes.partials.bulletin_styles')
    <style>
        body {
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>
@include('notes.partials.bulletin_body')
</body>
</html>
