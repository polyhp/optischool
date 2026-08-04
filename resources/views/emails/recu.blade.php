<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reçu de paiement disponible</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #f7fafc;
        }
        .header {
            background-color: #1e3a8a;
            color: #ffffff;
            padding: 15px;
            border-radius: 6px 6px 0 0;
            text-align: center;
        }
        .content {
            padding: 20px;
            background-color: #ffffff;
            border-radius: 0 0 6px 6px;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #718096;
        }
        .btn {
            display: inline-block;
            background-color: #10b981;
            color: #ffffff !important;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 9999px;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>{{ $ecoleName }}</h2>
        </div>
        <div class="content">
            <p>Bonjour,</p>
            <p>Nous vous informons qu'un paiement a été enregistré avec succès pour votre enfant <strong>{{ $student->PrenomApprenant }} {{ $student->NomApprenant }}</strong>.</p>
            <p>Vous trouverez le reçu de paiement sous format PDF en pièce jointe de cet e-mail.</p>
            <p>Vous pouvez également consulter l'historique complet des paiements depuis votre espace parent sur la plateforme.</p>
            <center>
                <a href="{{ $loginUrl }}" class="btn">Accéder à mon Espace Parent</a>
            </center>
            <p style="margin-top: 30px;">Cordialement,<br>L'administration de l'établissement.</p>
        </div>
        <div class="footer">
            <p>Cet e-mail a été envoyé automatiquement. Merci de ne pas y répondre.</p>
        </div>
    </div>
</body>
</html>
