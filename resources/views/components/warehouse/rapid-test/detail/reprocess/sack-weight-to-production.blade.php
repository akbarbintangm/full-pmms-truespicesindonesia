@if ($status_sack == '' || $status_sack == 10)
    <input class="form-control form-control-lg input-weight-to-production-rapid-test" style="width: 100px" readonly placeholder="0 Kg" type="number">
@elseif($status_sack == 0)
    @if ($sack_weight_to_production != null)
        <input class="form-control form-control-lg input-weight-to-production-rapid-test" style="width: 100px" readonly placeholder="0 Kg" type="number" value="{{ $sack_weight_to_production }}">
    @else
        <input class="form-control form-control-lg input-weight-to-production-rapid-test" style="width: 100px" placeholder="0 Kg" type="number">
    @endif
@elseif($status_sack == 99 || $status_sack == 98)
    <input class="form-control form-control-lg input-weight-to-production-rapid-test" style="width: 100px" readonly placeholder="0 Kg" type="number" value="{{ $sack_weight_to_production }}">
@elseif($status_sack == 1)
    <input class="form-control form-control-lg input-weight-to-production-rapid-test" style="width: 100px" readonly placeholder="0 Kg" type="number" value="{{ $hasil_sampel }}">
@endif
