@extends('layouts.app')

@section('title', 'Gestion des Salaires')
@section('page-title', 'Gestion des Salaires')

@section('content')
<div class="container-fluid py-4">
    
    <!-- Navigation par onglets (Tabs) -->
    <div class="card premium-card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <ul class="nav nav-tabs nav-justified border-bottom-0 premium-tabs" id="salairesTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active py-3 fw-bold" id="grille-tab" data-bs-toggle="tab" data-bs-target="#grille-panel" type="button" role="tab" aria-controls="grille-panel" aria-selected="true">
                        <i class="fa-solid fa-scale-balanced me-2"></i>Grille Salariale & Configuration
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold" id="suivi-tab" data-bs-toggle="tab" data-bs-target="#suivi-panel" type="button" role="tab" aria-controls="suivi-panel" aria-selected="false">
                        <i class="fa-solid fa-hand-holding-dollar me-2"></i>Suivi & Paiement Mensuel
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content" id="salairesTabsContent">
        <!-- Onglet 1 : Grille Salariale -->
        <div class="tab-pane fade show active" id="grille-panel" role="tabpanel" aria-labelledby="grille-tab">
            <div class="row g-4">
                <!-- Définir un salaire -->
                <div class="col-12 col-lg-4">
                    <div class="premium-card">
                        <div class="premium-card-header bg-gradient bg-primary text-white">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-hand-holding-dollar fs-5"></i>
                                <span>Définir un Salaire de Base</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('salaires.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Sélectionner l'Employé</label>
                                    <select name="idemploye" class="form-select premium-input premium-input-blue-control" required>
                                        <option value="">Choisir un employé</option>
                                        @foreach($employes as $emp)
                                            <option value="{{ $emp->idemploye }}">{{ $emp->nom }} {{ $emp->prenom }} ({{ $emp->typeEmploye->libelletypesemploye ?? 'N/A' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-600 text-secondary">Montant Mensuel (FCFA)</label>
                                    <input type="number" name="montant" class="form-control premium-input premium-input-blue-control" placeholder="Ex: 150000" min="0" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 premium-btn premium-btn-primary">
                                    <i class="fa-solid fa-save me-2"></i> Enregistrer le salaire
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Liste des Salaires -->
                <div class="col-12 col-lg-8">
                    <div class="premium-card h-100">
                        <div class="premium-card-header bg-gradient bg-primary text-white">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-scale-balanced fs-5"></i>
                                <span>Grille Salariale Actuelle</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table premium-table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Employé</th>
                                            <th>Rôle</th>
                                            <th>Téléphone</th>
                                            <th class="text-end">Montant du Salaire</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($salaires as $sal)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($sal->employe->nom . ' ' . $sal->employe->prenom) }}&background=f1f5f9&color=2563eb&rounded=true" alt="Avatar" width="36" height="36">
                                                        <div>
                                                            <span class="fw-bold d-block">{{ $sal->employe->nom }}</span>
                                                            <span class="text-secondary small">{{ $sal->employe->prenom }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill">
                                                        {{ $sal->employe->typeEmploye->libelletypesemploye ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td class="fw-medium text-secondary">{{ $sal->employe->tel ?? 'N/A' }}</td>
                                                <td class="text-end fw-bold text-success">
                                                    {{ number_format($sal->montant, 0, ',', ' ') }} F
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    <i class="fa-solid fa-money-check-dollar d-block fs-3 mb-2 opacity-50"></i>
                                                    Aucun salaire enregistré.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglet 2 : Suivi & Paiement Mensuel -->
        <div class="tab-pane fade" id="suivi-panel" role="tabpanel" aria-labelledby="suivi-tab">
            <div class="row g-4">
                <!-- Enregistrer un Paiement -->
                <div class="col-12 col-lg-4">
                    <div class="premium-card mb-4">
                        <div class="premium-card-header bg-gradient bg-success text-white">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-calendar-check fs-5"></i>
                                <span>Marquer un Paiement</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('salaires.payment.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-600 text-secondary">Employé</label>
                                    <select name="idemploye" id="pay_idemploye" class="form-select premium-input premium-input-blue-control" required>
                                        <option value="">Choisir un employé</option>
                                        @foreach($employes as $emp)
                                            <option value="{{ $emp->idemploye }}">{{ $emp->nom }} {{ $emp->prenom }} ({{ $emp->typeEmploye->libelletypesemploye ?? 'N/A' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-600 text-secondary">Mois</label>
                                        <select name="mois" id="pay_mois" class="form-select premium-input premium-input-blue-control" required>
                                            @foreach([1,2,3,4,5,6,7,8,9,10,11,12] as $month)
                                                <option value="{{ $month }}" {{ date('n') == $month ? 'selected' : '' }}>{{ str_pad($month, 2, '0', STR_PAD_LEFT) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-600 text-secondary">Année</label>
                                        <input type="number" name="annee" id="pay_annee" class="form-control premium-input premium-input-blue-control" value="{{ date('Y') }}" min="2000" max="2100" required>
                                    </div>
                                </div>

                                <!-- Dynamic Balance Block -->
                                <div id="balance_info_block" class="p-3 bg-light rounded-4 border mb-4 d-none">
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                        <span class="small text-secondary fw-semibold">Salaire de base :</span>
                                        <span class="fw-bold text-dark" id="lbl_base_salary">0 F</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                        <span class="small text-secondary fw-semibold">Déjà réglé ce mois :</span>
                                        <span class="fw-bold text-warning" id="lbl_montant_paye">0 F</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="small text-secondary fw-semibold">Reste à payer :</span>
                                        <span class="fw-bold text-danger" id="lbl_reste_a_payer">0 F</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-600 text-secondary">Montant Versé (FCFA)</label>
                                    <input type="number" name="montant_a_payer" id="pay_montant_a_payer" class="form-control premium-input premium-input-blue-control" placeholder="Ex: 50000" min="1" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-600 text-secondary">Responsable</label>
                                    <input type="text" name="responsable" class="form-control premium-input premium-input-blue-control" value="{{ Auth::user()->name }}" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-600 text-secondary">Commentaire / Notes (Optionnel)</label>
                                    <textarea name="commentaire" class="form-control premium-input premium-input-blue-control" placeholder="Ex: Avance sur salaire" rows="2"></textarea>
                                </div>
                                <button type="submit" id="btn_submit_payment" class="btn btn-success w-100 premium-btn premium-btn-success">
                                    <i class="fa-solid fa-check me-2"></i> Enregistrer le paiement
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Historique des Paiements -->
                <div class="col-12 col-lg-8">
                    <div class="premium-card h-100">
                        <div class="premium-card-header bg-gradient bg-success text-white">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-clock-rotate-left fs-5"></i>
                                <span>Historique des Paiements Mensuels</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table premium-table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Employé</th>
                                            <th>Mois / Année</th>
                                            <th class="text-end">Grille</th>
                                            <th class="text-end">Payé</th>
                                            <th class="text-end">Reste</th>
                                            <th class="text-center">Statut</th>
                                            <th>Responsable</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($payments as $payment)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($payment->employe->nom . ' ' . $payment->employe->prenom) }}&background=f1f5f9&color=2563eb&rounded=true" alt="Avatar" width="36" height="36">
                                                        <div>
                                                            <span class="fw-bold d-block">{{ $payment->employe->nom }} {{ $payment->employe->prenom }}</span>
                                                            <span class="text-secondary small">{{ $payment->employe->typeEmploye->libelletypesemploye ?? 'N/A' }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="fw-semibold">{{ str_pad($payment->mois, 2, '0', STR_PAD_LEFT) }} / {{ $payment->annee }}</td>
                                                <td class="text-end fw-semibold text-secondary">{{ number_format($payment->montant, 0, ',', ' ') }} F</td>
                                                <td class="text-end fw-bold text-success">{{ number_format($payment->montant_paye, 0, ',', ' ') }} F</td>
                                                <td class="text-end fw-bold {{ $payment->reste_a_payer > 0 ? 'text-danger' : 'text-secondary' }}">{{ number_format($payment->reste_a_payer, 0, ',', ' ') }} F</td>
                                                <td class="text-center">
                                                    @if($payment->statut === 'paid')
                                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-check me-1"></i> Payé</span>
                                                    @elseif($payment->statut === 'partial')
                                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-minus me-1"></i> Partiel</span>
                                                    @else
                                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-xmark me-1"></i> Impayé</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="small text-secondary d-block">{{ $payment->responsable }}</span>
                                                    @if($payment->commentaire)
                                                        <span class="text-muted italic small d-block" style="font-size: 0.75rem;"><i class="fa-regular fa-comment me-1"></i>{{ $payment->commentaire }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
                                                    <i class="fa-solid fa-clock-rotate-left d-block fs-3 mb-2 opacity-50"></i>
                                                    Aucun paiement mensuel enregistré.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Toggle tab activation programmatically if needed
        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab');
        if (tab === 'suivi') {
            $('#suivi-tab').click();
        }

        // Fetch salary balance details on selection or date change
        function updateSalaryDetails() {
            const employeeId = $('#pay_idemploye').val();
            const mois = $('#pay_mois').val();
            const annee = $('#pay_annee').val();

            if (!employeeId || !mois || !annee) {
                $('#balance_info_block').addClass('d-none');
                $('#pay_montant_a_payer').val('');
                return;
            }

            $.ajax({
                url: `/salaires/balance/${employeeId}/${mois}/${annee}`,
                method: 'GET',
                success: function(data) {
                    $('#lbl_base_salary').text(new Intl.NumberFormat('fr-FR').format(data.base_salary) + ' F');
                    $('#lbl_montant_paye').text(new Intl.NumberFormat('fr-FR').format(data.montant_paye) + ' F');
                    $('#lbl_reste_a_payer').text(new Intl.NumberFormat('fr-FR').format(data.reste_a_payer) + ' F');
                    
                    $('#pay_montant_a_payer').val(data.reste_a_payer).attr('max', data.reste_a_payer);
                    $('#balance_info_block').removeClass('d-none');

                    if (data.base_salary === 0) {
                        $('#btn_submit_payment').prop('disabled', true).text('Aucun salaire configuré');
                    } else if (data.reste_a_payer === 0) {
                        $('#btn_submit_payment').prop('disabled', true).text('Déjà entièrement payé');
                    } else {
                        $('#btn_submit_payment').prop('disabled', false).html('<i class="fa-solid fa-check me-2"></i> Enregistrer le paiement');
                    }
                },
                error: function() {
                    $('#balance_info_block').addClass('d-none');
                }
            });
        }

        $('#pay_idemploye, #pay_mois, #pay_annee').on('change', updateSalaryDetails);
    });
</script>
@endsection
