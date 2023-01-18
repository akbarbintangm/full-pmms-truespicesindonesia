@if ($status_sack == '' || $status_sack == 10)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" readonly type="number">
@elseif($status_sack == 0)
    <input class="form-control form-control-lg w-100 input-weight-after-reprocess-rapid-test" placeholder="0 Kg" type="number">
@elseif($status_sack == 99)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" readonly type="number" value="{{ $sack_weight_after_production }}">
@elseif($status_sack == 1)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" readonly type="number" value="{{ $hasil_sampel }}">
@endif
