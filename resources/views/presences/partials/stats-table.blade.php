@php
    $totPres = $counts['M']['presents'] + $counts['F']['presents'];
    $totAbs = $counts['M']['absents'] + $counts['F']['absents'];
    $totAbd = $counts['M']['abandons'] + $counts['F']['abandons'];
@endphp
<div class="table-responsive">
    <table class="table table-bordered text-center align-middle mb-0">
        <thead class="table-light text-secondary small">
            <tr><th></th><th>Présents</th><th>Absents</th><th>Abandons</th></tr>
        </thead>
        <tbody>
            <tr>
                <td class="fw-bold text-primary">Garçons</td>
                <td class="font-monospace" id="{{ $prefix }}-boys-presents">{{ $counts['M']['presents'] }}</td>
                <td class="font-monospace text-danger" id="{{ $prefix }}-boys-absents">{{ $counts['M']['absents'] }}</td>
                <td class="font-monospace text-muted" id="{{ $prefix }}-boys-abandons">{{ $counts['M']['abandons'] }}</td>
            </tr>
            <tr>
                <td class="fw-bold text-success">Filles</td>
                <td class="font-monospace" id="{{ $prefix }}-girls-presents">{{ $counts['F']['presents'] }}</td>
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
