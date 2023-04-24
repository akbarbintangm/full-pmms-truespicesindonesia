@if (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP')
	@if ($status != 0)
		<button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
	@elseif($status == 0)
		@if ($status_sack == 1 || $status_sack == '' || $status_sack == 10)
			<button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
		@elseif ($status_sack == 0)
			<button class="save-detail-rapid-test btn btn-primary btn-lg disabled btn-disabled" data-action="reprocess" data-id="{{ $id }}" disabled><i class="ni ni-check"></i></button>
		@elseif ($status_sack == 99 || $status_sack == 97)
			<button class="move-detail-rapid-test btn btn-secondary btn-lg disabled btn-disabled" data-action="reprocess" data-id="{{ $id }}" disabled><i class="ni ni-arrow-from-right"></i></button>
		@elseif ($status_sack == 98 || $status_sack == 96)
			<button class="move-detail-rapid-test btn btn-secondary btn-lg disabled btn-disabled" data-action="reprocess" data-id="{{ $id }}" disabled><i class="ni ni-package"></i></button>
		@endif
	@endif
@else
	@if ($status != 0)
		<button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
	@elseif($status == 0)
		@if ($status_sack == 1 || $status_sack == '' || $status_sack == 10)
			<button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
		@elseif ($status_sack == 0)
			<button class="save-detail-rapid-test btn btn-primary btn-lg" data-action="reprocess" data-id="{{ $id }}"><i class="ni ni-check"></i></button>
		@elseif ($status_sack == 99 || $status_sack == 97)
			<button class="move-detail-rapid-test btn btn-secondary btn-lg" data-action="reprocess" data-id="{{ $id }}"><i class="ni ni-arrow-from-right"></i></button>
		@elseif ($status_sack == 98 || $status_sack == 96)
			<button class="move-detail-rapid-test btn btn-secondary btn-lg disabled btn-disabled" data-action="reprocess" data-id="{{ $id }}" disabled><i class="ni ni-package"></i></button>
		@endif
	@endif
@endif
