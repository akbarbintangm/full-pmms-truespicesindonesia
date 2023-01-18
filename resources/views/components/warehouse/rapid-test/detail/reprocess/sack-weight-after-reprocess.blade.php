@if ($status_sack == '' || $status_sack == 10)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" disabled type="number">
@elseif($status_sack == 0)
    @if ($sack_weight_after_reprocess != null)
        <input class="form-control form-control-lg w-100" disabled placeholder="0 Kg" type="number" value="{{ $sack_weight_after_reprocess }}">
    @else
        <input class="form-control form-control-lg w-100 input-weight-after-reprocess-rapid-test" placeholder="0 Kg" type="number">
    @endif
@elseif($status_sack == 99)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" disabled type="number" value="{{ $sack_weight_after_reprocess }}">
@elseif($status_sack == 1)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" disabled type="number" value="{{ $hasil_sampel }}">
@endif
