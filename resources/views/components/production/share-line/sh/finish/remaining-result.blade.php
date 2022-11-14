@if ($status == 'unprinted')
    <b class="remaining-result">{{ $total_weight }}</b> Kg
@else
    <b>{{ $total_berat }}</b> Kg
@endif
