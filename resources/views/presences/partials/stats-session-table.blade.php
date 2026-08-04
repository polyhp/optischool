@php
    $sessionLabel = $session === 'matin' ? 'Matin' : 'Soir';
    $sessionIcon = $session === 'matin' ? 'fa-sun text-warning' : 'fa-moon text-primary';
    $totPres = $counts['M']['presents'] + $counts['F']['presents'];
    $totAbs = $counts['M']['absents'] + $counts['F']['absents'];
    $totAbd = $counts['M']['abandons'] + $counts['F']['abandons'];
    $total = $totPres + $totAbs;
    $ratioPres = $total > 0 ? round(($totPres / $total) * 100) : 0;
@endphp
<div class="card border-0 shadow-sm h-100">
    <div class="premium-card-header bg-gradient bg-primary text-white py-2">
        <span><i class="fa-solid {{ $sessionIcon }} me-2"></i>Statistiques — {{ $sessionLabel }}</span>
    </div>
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle mb-3 small">
                <thead class="table-light text-secondary">
                    <tr><th></th><th>Présents</th><th>Absents</th><th>Abandons</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold text-primary">Garçons</td>
                        <td class="font-monospace text-success" id="{{ $prefix }}-boys-presents">{{ $counts['M']['presents'] }}</td>
                        <td class="font-monospace text-danger" id="{{ $prefix }}-boys-absents">{{ $counts['M']['absents'] }}</td>
                        <td class="font-monospace text-muted" id="{{ $prefix }}-boys-abandons">{{ $counts['M']['abandons'] }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-success">Filles</td>
                        <td class="font-monospace text-success" id="{{ $prefix }}-girls-presents">{{ $counts['F']['presents'] }}</td>
                        <td class="font-monospace text-danger" id="{{ $prefix }}-girls-absents">{{ $counts['F']['absents'] }}</td>
                        <td class="font-monospace text-muted" id="{{ $prefix }}-girls-abandons">{{ $counts['F']['abandons'] }}</td>
                    </tr>
                    <tr class="table-success fw-bold">
                        <td>Total</td>
                        <td class="font-monospace" id="{{ $prefix }}-total-presents">{{ $totPres }}</td>
                        <td class="font-monospace text-danger" id="{{ $prefix }}-total-absents">{{ $totAbs }}</td>
                        <td class="font-monospace text-muted" id="{{ $prefix }}-total-abandons">{{ $totAbd }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="progress rounded-pill mb-2" style="height: 18px;">
            <div class="progress-bar bg-success" style="width: {{ $ratioPres }}%">{{ $ratioPres }}%</div>
        </div>
        <p class="small text-muted text-center mb-0">{{ $total }} élève(s) enregistré(s)</p>
    </div>
</div>
