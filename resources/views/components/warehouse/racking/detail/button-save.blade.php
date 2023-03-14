@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	@if ($status != 0)
		<button class="btn btn-primary btn-lg btn-disabled disabled" disabled><i class="ni ni-check"></i></button>
	@else
		@if ($status_sack != '')
			<button class="btn btn-primary btn-lg btn-disabled disabled" disabled><i class="ni ni-check"></i></button>
		@else
			<button class="save-detail-racking btn btn-primary btn-lg btn-disabled disabled" data-id="{{ $id }}" disabled><i class="ni ni-check"></i></button>
		@endif
	@endif
@else
	@if ($status != 0)
		<button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
	@else
		@if ($status_sack != '')
			<button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
		@else
			<button class="save-detail-racking btn btn-primary btn-lg" data-id="{{ $id }}"><i class="ni ni-check"></i></button>
		@endif
	@endif
@endif
