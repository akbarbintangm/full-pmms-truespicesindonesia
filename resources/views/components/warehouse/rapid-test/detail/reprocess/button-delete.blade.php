@if (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP')
	@if ($status != 0)
		<button class="btn btn-danger btn-lg disabled btn-disabled" disabled><i class="ni ni-undo"></i></button>
	@elseif($status == 0)
		@if ($status_sack == 1 || $status_sack == '' || $status_sack == 10)
			<button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
		@elseif ($status_sack == 99 || $status_sack == 97 || $status_sack == 0)
			<button class="reset-detail-rapid-test btn btn-danger btn-lg disabled btn-disabled" data-action="reprocess" data-id="{{ $id }}" disabled><i class="ni ni-undo"></i></button>
		@elseif ($status_sack == 98 || $status_sack == 96)
			<button class="reset-detail-rapid-test btn btn-danger btn-lg disabled btn-disabled" data-action="reprocess" data-id="{{ $id }}" disabled><i class="ni ni-undo"></i></button>
		@endif
	@endif
@else
	@if ($status != 0)
		<button class="btn btn-danger btn-lg disabled btn-disabled" disabled><i class="ni ni-undo"></i></button>
	@elseif($status == 0)
		@if ($status_sack == 1 || $status_sack == '' || $status_sack == 10)
			<button class="btn btn-danger btn-lg disabled btn-disabled" disabled><i class="ni ni-undo"></i></button>
		@elseif ($status_sack == 99 || $status_sack == 97 || $status_sack == 0)
			<button class="reset-detail-rapid-test btn btn-danger btn-lg" data-action="reprocess" data-id="{{ $id }}"><i class="ni ni-undo"></i></button>
		@elseif ($status_sack == 98 || $status_sack == 96)
			<button class="reset-detail-rapid-test btn btn-danger btn-lg" data-action="reprocess" data-id="{{ $id }}"><i class="ni ni-undo"></i></button>
		@endif
	@endif
@endif
