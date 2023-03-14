@if ($status_sack == '' || $status_sack == 10)
    <input class="form-control form-control-lg input-weight-rapid-test" readonly style="width: 100px" placeholder="0 Kg" type="number">
@elseif($status_sack == 0)
    <input class="form-control form-control-lg input-weight-rapid-test" readonly style="width: 100px" placeholder="0 Kg" type="number" value="{{ $hasil_sampel }}">
@elseif($status_sack == 99 || $status_sack == 98)
    <input class="form-control form-control-lg input-weight-rapid-test" readonly style="width: 100px" placeholder="0 Kg" type="number" value="{{ $sack_weight }}">
@elseif($status_sack == 1)
    <input class="form-control form-control-lg input-weight-rapid-test" readonly style="width: 100px" placeholder="0 Kg" type="number" value="{{ $hasil_sampel }}">
@endif
