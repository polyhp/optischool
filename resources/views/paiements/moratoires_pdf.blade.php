<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des moratoires actifs</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin-bottom: 4px; color: #0f172a; }
        .meta { font-size: 10px; color: #64748b; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; font-size: 10px; }
        .text-end { text-align: right; }
        .text-danger { color: #dc2626; }
        .badge { font-size: 9px; color: #b45309; }
    </style>
</head>
<body>
    <h1>Liste des Moratoires Actifs</h1>
    <div class="meta">
        @if($ecole)
            <strong>{{ $ecole->nom ?? $ecole->NomEcole ?? 'Établissement' }}</strong><br>
        @endif
        Généré le {{ $dateEdition }} —
        {{ count($moratoires) }} moratoire(s) actif(s)
    </div>

    <table>
        <thead>
            <tr>
                <th>Apprenant</th>
                <th>Classe</th>
                <th>Détails / Description</th>
                <th>Date Limite</th>
            </tr>
        </thead>
        <tbody>
            @forelse($moratoires as $m)
                <tr>
                    <td style="font-weight: bold;">{{ $m->NomApprenant }} {{ $m->PrenomApprenant }}</td>
                    <td>{{ $m->LibelleClasse }}</td>
                    <td>{{ $m->DetailMoratoire }}</td>
                    <td style="font-weight: bold;">{{ date('d/m/Y', strtotime($m->DateLimiteMoratoire)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #64748b;">Aucun moratoire actif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
