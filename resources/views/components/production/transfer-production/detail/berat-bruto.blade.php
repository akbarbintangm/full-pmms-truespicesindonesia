@if (Auth::user()->role == 'AP')
	<div class="form-group">
		<div class="form-control-wrap">
			<div class="input-group mb-3">
				@if ($berat_bruto_tf == 0)
					<input autocomplete="off" class="berat-bruto input-control form-control form-control-xl form-control-outlined disabled" data-idx="{{ $no_bagian }}" disabled id="berat-bruto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_bruto]" placeholder="0" type="number">
				@else
					<input autocomplete="off" class="berat-bruto input-control form-control form-control-xl form-control-outlined disabled" data-idx="{{ $no_bagian }}" disabled id="berat-bruto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_bruto]" placeholder="0" readonly type="number" value="{{ $berat_bruto_tf }}">
				@endif
				{{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
			</div>
		</div>
	</div>
@else
	<div class="form-group">
		<div class="form-control-wrap">
			<div class="input-group mb-3">
				@if ($berat_bruto_tf == 0)
					<input autocomplete="off" class="berat-bruto input-control form-control form-control-xl form-control-outlined" data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_bruto]" placeholder="0" type="number">
				@else
					<input autocomplete="off" class="berat-bruto input-control form-control form-control-xl form-control-outlined" data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_bruto]" placeholder="0" readonly type="number" value="{{ $berat_bruto_tf }}">
				@endif
				{{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
			</div>
		</div>
	</div>
@endif
