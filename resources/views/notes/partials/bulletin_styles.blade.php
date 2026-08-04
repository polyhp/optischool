<style>
    @page {
        margin: 0px;
    }
    html, body {
        margin: 0px !important;
        padding: 0px !important;
        height: 100%;
    }
    .bulletin-official-document,
    .bulletin-official-document * {
        box-sizing: border-box;
    }
    .bulletin-official-document {
        font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
        color: #0f172a;
        font-size: 11.5px;
        line-height: 1.45;
    }
    .bulletin-official-document .page {
        position: relative;
        height: auto;
        padding: 22px 26px 140px; /* bottom padding to reserve space for absolute footer */
        background: #fff;
    }
    .bulletin-official-document .header-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }
    .bulletin-official-document .logo-box {
        width: 80px;
        height: 80px;
        border: 2px solid #1e3a8a;
        border-radius: 12px;
        background: #f8fafc;
        text-align: center;
        vertical-align: middle;
    }
    .bulletin-official-document .logo-box img {
        max-width: 70px;
        max-height: 70px;
        object-fit: contain;
    }
    .bulletin-official-document .school-name {
        font-size: 18px;
        font-weight: bold;
        color: #1e3a8a;
        margin: 0 0 4px;
    }
    .bulletin-official-document .school-meta {
        font-size: 10.5px;
        color: #334155;
        line-height: 1.45;
        font-weight: bold;
    }
    .bulletin-official-document .title-box {
        border: 2.5px solid #1e3a8a;
        background: #eff6ff;
        color: #1e3a8a;
        padding: 12px 8px;
        text-align: center;
        border-radius: 10px;
        font-weight: bold;
        font-size: 13.5px;
    }
    .bulletin-official-document .title-box small {
        display: block;
        font-size: 9.5px;
        font-weight: bold;
        color: #475569;
        margin-top: 4px;
        text-transform: uppercase;
    }
    .bulletin-official-document .qr-box {
        text-align: right;
    }
    .bulletin-official-document .qr-box img {
        width: 90px;
        height: 90px;
        border: 2px solid #475569;
        border-radius: 10px;
    }
    .bulletin-official-document .qr-caption {
        font-size: 8.5px;
        color: #475569;
        font-weight: bold;
        margin-top: 4px;
    }
    .bulletin-official-document .divider {
        border-top: 3px solid #1e3a8a;
        margin: 10px 0 14px;
    }
    .bulletin-official-document .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }
    .bulletin-official-document .info-label {
        font-size: 9.5px;
        text-transform: uppercase;
        color: #475569;
        font-weight: bold;
        letter-spacing: 0.5px;
    }
    .bulletin-official-document .info-value {
        font-size: 14px;
        font-weight: bold;
        color: #0f172a;
        margin-top: 2px;
    }
    .bulletin-official-document .grades-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }
    .bulletin-official-document .grades-table th {
        background: #e2e8f0;
        border: 2px solid #334155;
        padding: 8px 7px;
        font-size: 11px;
        text-transform: uppercase;
        color: #0f172a;
        font-weight: bold;
    }
    .bulletin-official-document .grades-table td {
        border: 2px solid #cbd5e1;
        padding: 8px 7px;
        text-align: center;
        font-size: 12.5px;
        font-weight: bold;
        color: #0f172a;
    }
    .bulletin-official-document .grades-table .subject-name {
        text-align: left;
        font-weight: bold;
        color: #0f172a;
    }
    .bulletin-official-document .grades-table .total-row {
        background: #d1fae5;
        font-weight: bold;
    }
    .bulletin-official-document .grades-table .total-row td {
        border: 2.5px solid #059669;
        font-size: 13.5px;
        font-weight: bold;
    }
    .bulletin-official-document .summary-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 12px 0;
        margin-bottom: 16px;
    }
    .bulletin-official-document .summary-card {
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px;
        background: #f8fafc;
    }
    .bulletin-official-document .summary-card.highlight {
        background: #eff6ff;
        border: 2.5px solid #1e3a8a;
    }
    .bulletin-official-document .summary-label {
        font-size: 9.5px;
        text-transform: uppercase;
        color: #475569;
        font-weight: bold;
        margin-bottom: 4px;
    }
    .bulletin-official-document .summary-value {
        font-size: 17px;
        font-weight: bold;
        color: #1e3a8a;
    }
    .bulletin-official-document .signatures {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
    }
    .bulletin-official-document .signatures th {
        background: #f1f5f9;
        border: 2px solid #334155;
        padding: 8px;
        font-size: 10.5px;
        text-transform: uppercase;
        color: #0f172a;
        font-weight: bold;
        text-align: center;
        width: 33.33%;
    }
    .bulletin-official-document .signatures td {
        border: 2px solid #334155;
        height: 75px;
        vertical-align: top;
        background: #fff;
    }
    .bulletin-official-document .certification-box {
        position: fixed;
        bottom: 20px;
        left: 26px;
        right: 26px;
        border: 2.5px dashed #1e3a8a;
        padding: 10px;
        font-size: 9.5px;
        color: #0f172a;
        text-align: center;
        line-height: 1.45;
        border-radius: 10px;
        background: #f8fafc;
    }
    .bulletin-official-document .certification-title {
        font-weight: bold;
        color: #1e3a8a;
        margin-bottom: 4px;
        text-transform: uppercase;
        font-size: 10.5px;
        letter-spacing: 0.6px;
    }
    .bulletin-official-document .footer-note-text {
        margin-top: 6px;
        font-size: 8.5px;
        color: #475569;
        border-top: 1px dotted #cbd5e1;
        padding-top: 5px;
        font-weight: bold;
    }
</style>
