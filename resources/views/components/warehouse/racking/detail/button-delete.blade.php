@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	@if ($status != 0)
		<button class="btn btn-danger btn-lg btn-disabled disabled" disabled><i class="ni ni-undo"></i></button>
	@else
		@if ($status_sack != '')
			<button class="reset-detail-racking btn btn-danger btn-lg btn-disabled disabled" data-id="{{ $id }}" disabled><i class="ni ni-undo"></i></button>
		@else
			<button class="btn btn-danger btn-lg btn-disabled disabled" disabled><i class="ni ni-undo"></i></button>
		@endif
	@endif
@else
	@if ($status != 0)
		<button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
	@else
		@if ($status_sack != '')
			<button class="reset-detail-racking btn btn-danger btn-lg" data-id="{{ $id }}"><i class="ni ni-undo"></i></button>
		@else
			<button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
		@endif
	@endif
@endif
