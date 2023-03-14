@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	@if ($status == 1)
		<a class="btn btn-md btn-danger disabled btn-disabled disabled text-left text-white" disabled><em class="icon ni ni-undo"></em></a>
	@else
		<a class="delete-row btn btn-md btn-danger btn-disabled disabled text-left text-white" disabled><em class="icon ni ni-undo"></em></a>
	@endif
@else
	@if ($status == 1)
		<a class="btn btn-md btn-danger disabled btn-disabled text-left text-white" disabled="disabled"><em class="icon ni ni-undo"></em></a>
	@else
		<a class="delete-row btn btn-md btn-danger text-left text-white"><em class="icon ni ni-undo"></em></a>
	@endif
@endif
