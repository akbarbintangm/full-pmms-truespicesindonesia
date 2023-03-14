@if ($status_sack == '' || $status_sack == 10)
    <input class="form-control form-control-lg input-weight-after-reprocess-rapid-test" style="width: 100px" placeholder="0 Kg" readonly type="number">
@elseif($status_sack == 0)
    @if ($sack_weight_after_reprocess != null)
        <input class="form-control form-control-lg input-weight-after-reprocess-rapid-test" style="width: 100px" readonly placeholder="0 Kg" type="number" value="{{ $sack_weight_after_reprocess }}">
    @else
        <input class="form-control form-control-lg input-weight-after-reprocess-rapid-test" style="width: 100px" placeholder="0 Kg" type="number">
    @endif
@elseif($status_sack == 99 || $status_sack == 98)
    <input class="form-control form-control-lg input-weight-after-reprocess-rapid-test" placeholder="0 Kg" style="width: 100px" readonly type="number" value="{{ $sack_weight_after_reprocess }}">
@elseif($status_sack == 1)
    <input class="form-control form-control-lg input-weight-after-reprocess-rapid-test" placeholder="0 Kg" style="width: 100px" readonly type="number" value="{{ $hasil_sampel }}">
@endif
