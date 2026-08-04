<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport d'Inventaire du Matériel</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333333;
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            margin-bottom: 25px;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 10px;
        }
        .header table {
            width: 100%;
            border-collapse: collapse;
        }
        .school-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
        }
        .report-title {
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 5px;
            text-align: right;
        }
        .report-date {
            font-size: 10px;
            color: #64748b;
            text-align: right;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            background-color: #f1f5f9;
            padding: 6px 10px;
            margin-top: 20px;
            margin-bottom: 10px;
            border-left: 3px solid #3b82f6;
        }
        
        /* Stats Table */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .stats-table th, .stats-table td {
            border: 1px solid #e2e8f0;
            padding: 8px;
            text-align: center;
        }
        .stats-table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .stats-value {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
        }
        .bg-available { color: #16a34a; }
        .bg-assigned { color: #2563eb; }
        .bg-maintenance { color: #d97706; }
        .bg-defective { color: #dc2626; }
        
        /* Main Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .items-table th, .items-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }
        .items-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
        }
        .items-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .badge-available { background-color: #dcfce7; color: #15803d; }
        .badge-assigned { background-color: #dbeafe; color: #1e40af; }
        .badge-maintenance { background-color: #fef3c7; color: #92400e; }
        .badge-defective { background-color: #fee2e2; color: #991b1b; }
        .badge-reforme { background-color: #f1f5f9; color: #475569; }

        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            height: 20px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="school-name">OptiClass ERP</div>
                    <div style="color: #64748b; font-size: 10px;">Système de Gestion Scolaire Intégré</div>
                </td>
                <td>
                    <div class="report-title">Inventaire du Matériel</div>
                    <div class="report-date">Généré le {{ date('d/m/Y H:i') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">1. Récapitulatif de l'État du Stock</div>
    <table class="stats-table">
        <thead>
            <tr>
                <th>Total Matériels</th>
                <th>Disponibles</th>
                <th>Affectés</th>
                <th>En Maintenance</th>
                <th>Défectueux</th>
                <th>Mis au Rebut</th>
                <th>En Fin de Vie</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="stats-value">{{ $stats['total'] }}</td>
                <td class="stats-value bg-available">{{ $stats['disponibles'] }}</td>
                <td class="stats-value bg-assigned">{{ $stats['affectes'] }}</td>
                <td class="stats-value bg-maintenance">{{ $stats['maintenance'] }}</td>
                <td class="stats-value bg-defective">{{ $stats['defectueux'] }}</td>
                <td class="stats-value" style="color: #475569;">{{ $stats['reforme'] }}</td>
                <td class="stats-value" style="color: #7c3aed;">{{ $stats['fin_vie'] }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">2. Répartition par État Physique</div>
    <table class="stats-table">
        <thead>
            <tr>
                <th>Neuf</th>
                <th>Bon état</th>
                <th>Usagé</th>
                <th>Abîmé</th>
                <th>Mauvais état</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="stats-value" style="color: #0d9488;">{{ $stats['neuf'] }}</td>
                <td class="stats-value" style="color: #16a34a;">{{ $stats['bon'] }}</td>
                <td class="stats-value" style="color: #4f46e5;">{{ $stats['usage'] }}</td>
                <td class="stats-value" style="color: #ea580c;">{{ $stats['abime'] }}</td>
                <td class="stats-value" style="color: #e11d48;">{{ $stats['mauvais'] }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">3. Liste Détaillée du Matériel</div>
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 10%;">Code</th>
                <th style="width: 25%;">Désignation</th>
                <th style="width: 20%;">Catégorie</th>
                <th style="width: 12%;">État</th>
                <th style="width: 15%;">État Physique</th>
                <th style="width: 18%;">Affectation / Détenteur</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td style="font-family: monospace; font-weight: bold; color: #1e293b;">{{ $item->code }}</td>
                    <td style="font-weight: bold; color: #0f172a;">{{ $item->libelle }}</td>
                    <td>
                        {{ $item->subcategory->parent->libelle ?? '' }}
                        @if(isset($item->subcategory->libelle))
                            &gt; {{ $item->subcategory->libelle }}
                        @endif
                    </td>
                    <td>
                        @if($item->etat === 'disponible')
                            <span class="badge badge-available">Disponible</span>
                        @elseif($item->etat === 'affecte')
                            <span class="badge badge-assigned">Affecté</span>
                        @elseif($item->etat === 'en_maintenance')
                            <span class="badge badge-maintenance">Maintenance</span>
                        @elseif($item->etat === 'defectueux')
                            <span class="badge badge-defective">Défectueux</span>
                        @else
                            <span class="badge badge-reforme">Rebut</span>
                        @endif
                    </td>
                    <td>{{ $item->etat_physique ?? 'Neuf' }}</td>
                    <td>
                        @if($item->etat === 'affecte' && $item->employe)
                            <span style="font-weight: 500;">{{ $item->employe->nom }} {{ $item->employe->prenom }}</span>
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Aucune</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px; color: #64748b;">
                        Aucun matériel enregistré dans la base de données.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        OptiClass ERP — Rapport d'inventaire automatique du matériel. Page 1 sur 1
    </div>

</body>
</html>
