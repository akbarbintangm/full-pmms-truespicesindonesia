@if (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP')
	@if ($status_sack == '' || $status_sack == 10)
		<input class="form-control form-control-lg input-weight-rapid-test disabled" disabled placeholder="0 Kg" readonly style="width: 100px" type="number">
	@elseif($status_sack == 0)
		<input class="form-control form-control-lg input-weight-rapid-test disabled" disabled placeholder="0 Kg" readonly style="width: 100px" type="number" value="{{ $hasil_sampel }}">
	@elseif($status_sack == 99 || $status_sack == 98 || $status_sack == 97 || $status_sack == 96)
		<input class="form-control form-control-lg input-weight-rapid-test disabled" disabled placeholder="0 Kg" readonly style="width: 100px" type="number" value="{{ $sack_weight }}">
	@elseif($status_sack == 1)
		<input class="form-control form-control-lg input-weight-rapid-test disabled" disabled placeholder="0 Kg" readonly style="width: 100px" type="number" value="{{ $hasil_sampel }}">
	@endif
@else
	@if ($status_sack == '' || $status_sack == 10)
		<input class="form-control form-control-lg input-weight-rapid-test" placeholder="0 Kg" readonly style="width: 100px" type="number">
	@elseif($status_sack == 0)
		<input class="form-control form-control-lg input-weight-rapid-test" placeholder="0 Kg" readonly style="width: 100px" type="number" value="{{ $hasil_sampel }}">
	@elseif($status_sack == 99 || $status_sack == 98 || $status_sack == 97 || $status_sack == 96)
		<input class="form-control form-control-lg input-weight-rapid-test" placeholder="0 Kg" readonly style="width: 100px" type="number" value="{{ $sack_weight }}">
	@elseif($status_sack == 1)
		<input class="form-control form-control-lg input-weight-rapid-test" placeholder="0 Kg" readonly style="width: 100px" type="number" value="{{ $hasil_sampel }}">
	@endif
@endif
