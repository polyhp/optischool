<div class="bulletin-official-document">
    <div class="page">
        <table class="header-table">
            <tr>
                <td style="width: 58%; vertical-align: top;">
                    <table style="border-collapse: collapse;">
                        <tr>
                            <td class="logo-box">
                                @if(!empty($logoDataUri))
                                    <img src="{{ $logoDataUri }}" alt="Logo">
                                @elseif(!empty($ecole?->logo))
                                    <img src="{{ asset('storage/' . $ecole->logo) }}" alt="Logo">
                                @else
                                    <div style="font-size: 28px; color: #1e3a8a; padding-top: 18px;">🏫</div>
                                @endif
                            </td>
                            <td style="padding-left: 12px; vertical-align: top;">
                                <div class="school-name">{{ $ecole->name ?? 'Établissement scolaire' }}</div>
                                <div class="school-meta">
                                    @if(!empty($ecole?->phone)) Tél : {{ $ecole->phone }}<br>@endif
                                    @if(!empty($ecole?->email)) Email : {{ $ecole->email }}<br>@endif
                                    @if(!empty($annee)) Année scolaire : {{ $annee->libelle }}@endif
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 22%; vertical-align: top;">
                    <div class="title-box">
                        @if(isset($typeEvaluation) && $typeEvaluation)
                            {{ strtoupper($typeEvaluation->libelle_type_evaluation) }}
                        @else
                            BULLETIN DE NOTES
                        @endif
                        <small>Document officiel</small>
                    </div>
                </td>
                <td class="qr-box" style="width: 20%; vertical-align: top;">
                    <img src="{{ $qrCodeDataUri }}" alt="QR Code sécurité">
                    <div class="qr-caption">Vérification d'authenticité</div>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="info-table">
            <tr>
                <td style="width: 48%;">
                    <div class="info-label">Élève</div>
                    <div class="info-value">{{ $student->NomApprenant }} {{ $student->PrenomApprenant }}</div>
                </td>
                <td style="width: 26%;">
                    <div class="info-label">Classe</div>
                    <div class="info-value">{{ $classe->LibelleClasse }}</div>
                </td>
                <td style="width: 26%;">
                    <div class="info-label">Rang</div>
                    <div class="info-value" style="color:#dc2626;">
                        @if(is_numeric($rank))
                            {{ $rank }}<sup>e</sup> / {{ $classSize }}
                        @else
                            {{ $rank }} / {{ $classSize }}
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        <table class="grades-table">
            <thead>
                <tr>
                    <th class="subject-name" style="text-align:left;">Matière / Cours</th>
                    <th>Moyenne /20</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $sub)
                    <tr>
                        <td class="subject-name">{{ $sub['name'] }}</td>
                        <td>{{ $sub['average'] !== null ? number_format($sub['average'], 2) : '—' }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td class="subject-name">Moyenne générale</td>
                    <td style="color:#15803d;">{{ $generalAverage !== null ? number_format($generalAverage, 2) . ' / 20' : '—' }}</td>
                </tr>
            </tbody>
        </table>

        <table class="summary-table">
            <tr>
                <td style="width:50%;">
                    <div class="summary-card">
                        <div class="summary-label">Matières notées</div>
                        <div class="summary-value">{{ $totalCoef }}</div>
                    </div>
                </td>
                <td style="width:50%;">
                    <div class="summary-card highlight">
                        <div class="summary-label">Moyenne générale</div>
                        <div class="summary-value">
                            {{ $generalAverage !== null ? number_format($generalAverage, 2) . ' / 20' : 'Aucune note' }}
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <table class="signatures">
            <tr>
                <th>Appréciation de l'enseignant</th>
                <th>Avis des parents</th>
                <th>Le chef d'établissement</th>
            </tr>
            <tr>
                <td style="padding: 8px; font-size: 10px;">
                    @if(isset($bulletin_record) && $bulletin_record)
                        <div style="font-weight: bold; color: #1e3a8a; margin-bottom: 4px;">
                            Avis : {{ $bulletin_record->avis_enseignant ?? 'Non défini' }}
                        </div>
                        <div style="font-style: italic; color: #334155; margin-bottom: 4px;">
                            &ldquo;{{ $bulletin_record->appreciation_enseignant ?: 'Aucune appréciation renseignée.' }}&rdquo;
                        </div>
                        @if(isset($inscription) && $inscription->decision_annuelle)
                            <div style="font-weight: bold; color: #15803d; margin-top: 4px;">
                                Décision de Fin d'Année : {{ $inscription->decision_annuelle }}
                            </div>
                        @endif
                    @else
                        <div style="color: #64748b; font-style: italic;">En attente de saisie...</div>
                    @endif
                </td>
                <td style="padding: 8px; font-size: 10px; text-align: center; vertical-align: middle;">
                    @if(isset($bulletin_record) && $bulletin_record->parent_signed)
                        <div style="color: #15803d; font-weight: bold; font-size: 11px;">
                            ✍️ LU & APPROUVÉ
                        </div>
                        <div style="font-size: 9px; color: #334155; margin-top: 2px;">
                            Signé électroniquement par le parent
                        </div>
                        <div style="font-size: 8px; color: #64748b; margin-top: 2px;">
                            le {{ date('d/m/Y à H:i', strtotime($bulletin_record->parent_signed_at)) }}
                        </div>
                    @else
                        <div style="color: #64748b; font-style: italic; margin-top: 15px;">
                            Signature en attente
                        </div>
                    @endif
                </td>
                <td style="padding: 8px; text-align: center; vertical-align: bottom;">
                    <div style="font-size: 8px; color: #64748b; margin-bottom: 2px;">Signature & Sceau</div>
                </td>
            </tr>
        </table>

        <div class="certification-box">
            <div class="certification-title">
                🛡️ CERTIFICATION NUMÉRIQUE OPTISCHOOL
            </div>
            Ce bulletin de notes officiel est édité et certifié conforme par la plateforme de gestion académique <strong>OptiSchool</strong>.<br>
            L'authenticité de ce document et l'intégrité de ses notes peuvent être vérifiées instantanément à tout moment en scannant le QR code de sécurité.<br>
            Identifiant unique de certification : <span style="font-family: monospace; font-weight: bold; color: #1e3a8a;">{{ strtoupper(substr(md5(($student->IdApprenant ?? '0') . '-' . ($classe->IdClasse ?? '0')), 0, 16)) }}</span>
            <div class="footer-note-text">
                Document généré le {{ ($generatedAt ?? now())->format('d/m/Y à H:i') }} — Code de vérification intégré au QR.
            </div>
        </div>
    </div>
</div>
