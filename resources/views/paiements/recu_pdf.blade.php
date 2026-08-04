<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de paiement — {{ $student->NomApprenant }} {{ $student->PrenomApprenant }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #334155; margin: 0; padding: 0; }
        .receipt-container { padding: 20px; }
        .header { border-bottom: 3px solid #1e3a8a; padding-bottom: 15px; margin-bottom: 20px; }
        .school-name { font-size: 18px; font-weight: bold; color: #1e3a8a; text-transform: uppercase; }
        .school-info { font-size: 10px; color: #64748b; margin-top: 5px; }
        .receipt-title { font-size: 20px; font-weight: bold; text-align: center; color: #0f172a; margin: 20px 0; text-transform: uppercase; letter-spacing: 1px; }
        
        .info-grid { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
        .info-grid td { padding: 6px 0; vertical-align: top; border: none; }
        .info-label { font-weight: bold; color: #475569; width: 150px; }
        .info-value { color: #0f172a; }

        .items-table { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 20px; }
        .items-table th { background: #1e3a8a; color: #ffffff; font-weight: bold; font-size: 11px; padding: 10px 12px; text-align: left; border: 1px solid #1e3a8a; }
        .items-table td { padding: 10px 12px; border: 1px solid #e2e8f0; font-size: 11px; }
        .text-end { text-align: right; }
        
        .total-box { margin-top: 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; width: 250px; float: right; }
        .total-row { display: table; width: 100%; margin-bottom: 6px; }
        .total-label { display: table-cell; font-weight: bold; color: #475569; }
        .total-value { display: table-cell; text-align: right; font-weight: bold; color: #1e3a8a; font-size: 13px; }
        
        .footer-signatures { width: 100%; margin-top: 60px; clear: both; }
        .footer-signatures td { text-align: center; width: 50%; font-weight: bold; color: #475569; }
        .signature-line { margin-top: 60px; border-top: 1px dashed #cbd5e1; width: 180px; margin-left: auto; margin-right: auto; }
        
        .thank-you { text-align: center; font-style: italic; color: #64748b; margin-top: 50px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="border: none; width: 65%;">
                        <div class="school-name">{{ $ecole->name ?? $ecole->NomEcole ?? 'OPTISCHOOL' }}</div>
                        <div class="school-info">
                            Année Scolaire : {{ $anneeScolaire->LibelleAnneeScolaire ?? 'En cours' }}<br>
                            E-mail : {{ $ecole->email ?? '—' }} | Tél : {{ $ecole->telephone ?? '—' }}
                        </div>
                    </td>
                    <td style="border: none; width: 35%; text-align: right; vertical-align: middle;">
                        @if(isset($qrCodeDataUri))
                            <img src="{{ $qrCodeDataUri }}" style="width: 70px; height: 70px; margin-bottom: 5px;" alt="QR Code"><br>
                        @endif
                        <span style="font-size: 11px; color: #64748b; font-weight: bold;">
                            Date : {{ $dateSaisie }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        <div class="receipt-title">REÇU DE PAIEMENT</div>

        <table class="info-grid">
            <tr>
                <td class="info-label">Reçu N° :</td>
                <td class="info-value" style="font-weight: bold; font-family: monospace;">REC-{{ date('Y') }}-{{ str_pad($paymentReferenceId, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="info-label">Nom de l'élève :</td>
                <td class="info-value" style="font-weight: bold;">{{ $student->NomApprenant }} {{ $student->PrenomApprenant }}</td>
            </tr>
            <tr>
                <td class="info-label">Classe :</td>
                <td class="info-value">{{ $classe->LibelleClasse ?? '—' }}</td>
            </tr>
            <tr>
                <td class="info-label">Date effective :</td>
                <td class="info-value">{{ $datePaiement }}</td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Désignation (Type de frais)</th>
                    <th class="text-end" style="width: 150px;">Montant Versé</th>
                    <th class="text-end" style="width: 150px;">Reste à Payer</th>
                </tr>
            </thead>
            <tbody>
                @php $totalPaye = 0; @endphp
                @foreach($payments as $p)
                    @php $totalPaye += $p->MontantPaye; @endphp
                    <tr>
                        <td>{{ $p->typePaiement->LibelleTypePaiement ?? '—' }}</td>
                        <td class="text-end font-monospace" style="font-weight: bold;">{{ number_format($p->MontantPaye, 0, ',', ' ') }} F</td>
                        <td class="text-end font-monospace text-danger">
                            {{ number_format($remainingBalances[$p->IdTypePaiement] ?? 0, 0, ',', ' ') }} F
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-box">
            <div class="total-row">
                <span class="total-label">Total Réglé :</span>
                <span class="total-value">{{ number_format($totalPaye, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>

        <div style="clear: both;"></div>

        <table class="footer-signatures">
            <tr>
                <td style="border: none;">
                    Le Parent d'élève
                    <div class="signature-line"></div>
                </td>
                <td style="border: none;">
                    L'Administration
                    <div class="signature-line"></div>
                </td>
            </tr>
        </table>

        <div class="thank-you">
            Merci pour votre confiance. Ce document tient lieu de reçu officiel de paiement.
        </div>
    </div>
</body>
</html>
