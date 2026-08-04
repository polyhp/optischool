<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $type === 'rapport' ? 'Rapport global des impayés' : 'Liste des impayés' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin-bottom: 4px; color: #0f172a; }
        .meta { font-size: 10px; color: #64748b; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; font-size: 10px; }
        .text-end { text-align: right; }
        .text-danger { color: #dc2626; }
        .text-success { color: #16a34a; }
        .total-row { background: #fef2f2; font-weight: bold; }
        .badge { font-size: 9px; color: #b45309; }
    </style>
</head>
<body>
    <h1>{{ $type === 'rapport' ? 'Rapport global des impayés' : 'Liste détaillée des impayés' }}</h1>
    <div class="meta">
        @if($ecole)
            <strong>{{ $ecole->nom ?? $ecole->NomEcole ?? 'Établissement' }}</strong><br>
        @endif
        Date d'actualisation : {{ date('d/m/Y', strtotime($report['date_reference'])) }} —
        Généré le {{ $generatedAt }} —
        {{ $report['nb_impayes'] }} apprenant(s) concerné(s)
    </div>

    @if($type === 'rapport')
        <table>
            <thead>
                <tr>
                    <th>Classe</th>
                    <th class="text-end">Nb impayés</th>
                    <th class="text-end">Total payé</th>
                    <th class="text-end">Total dû</th>
                </tr>
            </thead>
            <tbody>
                @foreach($report['rapports_par_classe'] as $classe)
                    <tr>
                        <td>{{ $classe['classe'] }}</td>
                        <td class="text-end">{{ $classe['nb_apprenants'] }}</td>
                        <td class="text-end text-success">{{ number_format($classe['total_paye'], 0, '.', ' ') }} F</td>
                        <td class="text-end text-danger">{{ number_format($classe['total_du'], 0, '.', ' ') }} F</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td>TOTAL GLOBAL</td>
                    <td class="text-end">{{ $report['nb_impayes'] }}</td>
                    <td></td>
                    <td class="text-end text-danger">{{ number_format($report['total_global'], 0, '.', ' ') }} FCFA</td>
                </tr>
            </tbody>
        </table>
    @else
        @php
            $lignesParClasse = collect($report['lignes'])->groupBy('classe');
        @endphp

        @foreach($lignesParClasse as $classeName => $lignesClasse)
            <div style="page-break-inside: avoid; margin-bottom: 20px;">
                <h3 style="margin-top: 15px; margin-bottom: 5px; font-size: 13px; border-bottom: 2px solid #1e293b; padding-bottom: 4px; color: #1e3a8a;">
                    Classe : {{ $classeName }}
                </h3>
                <table style="margin-top: 0;">
                    <thead>
                        <tr>
                            <th>Nom et Prénom</th>
                            <th class="text-end" style="width: 150px;">Montant dû</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lignesClasse as $ligne)
                            <tr>
                                <td>{{ $ligne['nom'] }} {{ $ligne['prenom'] }}</td>
                                <td class="text-end text-danger" style="font-weight: bold;">{{ number_format($ligne['montant_du'], 0, '.', ' ') }} F</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif
</body>
</html>
