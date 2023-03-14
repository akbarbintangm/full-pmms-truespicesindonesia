@if (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP')
	@if ($status != 0)
		<button class="btn btn-danger btn-lg disabled btn-disabled" disabled><i class="ni ni-undo"></i></button>
	@elseif($status == 0)
		@if ($status_sack == '' || $status_sack == 0 || $status_sack == 10 || $status_sack == 99)
			<button class="btn btn-danger btn-lg disabled btn-disabled" disabled><i class="ni ni-undo"></i></button>
		@elseif ($status_sack == 1)
			<button class="reset-detail-rapid-test btn disabled btn-disabled btn-danger btn-lg" data-action="passed" data-id="{{ $id }}" disabled><i class="ni ni-undo"></i></button>
		@endif
	@endif
@else
	@if ($status != 0)
		<button class="btn btn-danger btn-lg disabled btn-disabled" disabled><i class="ni ni-undo"></i></button>
	@elseif($status == 0)
		@if ($status_sack == '' || $status_sack == 0 || $status_sack == 10 || $status_sack == 99)
			<button class="btn btn-danger btn-lg disabled btn-disabled" disabled><i class="ni ni-undo"></i></button>
		@elseif ($status_sack == 1)
			<button class="reset-detail-rapid-test btn btn-danger btn-lg" data-action="passed" data-id="{{ $id }}"><i class="ni ni-undo"></i></button>
		@endif
	@endif
@endif
