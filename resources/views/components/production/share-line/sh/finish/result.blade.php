@if ($status == 'unprinted')
    <b class="result">{{ $total_final }}</b> Kg
@else
    <b>{{ $sisa_hasil_berat }}</b> Kg
@endif
