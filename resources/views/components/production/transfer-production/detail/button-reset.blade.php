@if (Auth::user()->role == 'AP')
	@if ($status == 1)
		<button class="btn-block btn btn-md btn-danger disabled btn-disabled" disabled="disabled">
			<em class="icon ni ni-undo"></em>
		</button>
	@else
		<button class="reset-selected-row btn-block btn btn-md btn-danger disabled btn-disabled" disabled>
			<em class="icon ni ni-undo"></em>
		</button>
	@endif
@else
	@if ($status == 1)
		<button class="btn-block btn btn-md btn-danger disabled btn-disabled" disabled="disabled">
			<em class="icon ni ni-undo"></em>
		</button>
	@else
		<button class="reset-selected-row btn-block btn btn-md btn-danger">
			<em class="icon ni ni-undo"></em>
		</button>
	@endif
@endif
