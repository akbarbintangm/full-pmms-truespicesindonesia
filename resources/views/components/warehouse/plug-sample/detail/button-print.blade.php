@if ($status != 0)
	<button class="btn btn-dark btn-lg btn-disabled" disabled><i class="ni ni-printer-fill"></i></button>
@else
	@if ($id_plug_sample_in_ultraviolet == $id || $id_plug_sample_in_ultraviolet != null)
		<button class="print-detail-sample btn btn-dark btn-lg" data-id-ultraviolet="{{ $id_ultraviolet }}" data-id="{{ $id }}"><i class="ni ni-printer-fill"></i></button>
	@else
		<button class="print-detail-sample btn btn-dark btn-lg btn-disabled" disabled><i class="ni ni-printer-fill"></i></button>
	@endif
@endif
