@if ($status == 'unprinted')
    <b class="remaining-result">{{ $total_weight }}</b> Kg
@else
    @if ($total_berat_akhir != null)
        <b>{{ $total_berat }}</b> Kg + <b>{{ $total_berat_akhir }}</b> Kg
    @else
        <b>{{ $total_berat }}</b> Kg
    @endif
@endif
