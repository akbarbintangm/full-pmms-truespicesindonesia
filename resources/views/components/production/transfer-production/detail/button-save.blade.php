@if (Auth::user()->role == 'AP')
	@if ($status == 1)
		<button class="text-light printing btn btn-md btn-primary btn-block btn-disabled disabled mb-3 text-right" data-idx="{{ $no_bagian }}" disabled id="print-button-{{ $no_bagian }}"><em class="icon ni ni-check"></em></button>
	@else
		@if ($berat_bruto_tf != 0 || $berat_bruto_tf != null)
			<button class="text-light printed btn btn-md btn-primary btn-block btn-disabled disabled mb-3 text-right" data-idx="{{ $no_bagian }}" disabled id="print-button-{{ $no_bagian }}"><em class="icon ni ni-check"></em></button>
		@else
			<button class="text-light printed btn btn-md btn-primary btn-block btn-disabled disabled mb-3 text-right" data-idx="{{ $no_bagian }}" disabled id="print-button-{{ $no_bagian }}"><em class="icon ni ni-printer-fill"></em></button>
		@endif
	@endif
@else
	@if ($status == 1)
		<button class="text-light printing btn btn-md btn-primary btn-block disabled mb-3 text-right" data-idx="{{ $no_bagian }}" disabled="disabled" id="print-button-{{ $no_bagian }}"><em class="icon ni ni-check"></em></button>
	@else
		@if ($berat_bruto_tf != 0 || $berat_bruto_tf != null)
			<button class="text-light printed btn btn-md btn-primary btn-block mb-3 text-right" data-idx="{{ $no_bagian }}" id="print-button-{{ $no_bagian }}"><em class="icon ni ni-check"></em></button>
		@else
			<button class="text-light printed btn btn-md btn-primary btn-block disabled mb-3 text-right" data-idx="{{ $no_bagian }}" disabled="disabled" id="print-button-{{ $no_bagian }}"><em class="icon ni ni-printer-fill"></em></button>
		@endif
	@endif
@endif
