@if (Auth::user()->role == 'AP')
	<div class="form-group">
		<div class="form-control-wrap">
			<div class="input-group mb-3">
				<input autocomplete="off" class="berat-netto input-control form-control form-control-xl form-control-outlined disabled" data-idx="{{ $no_bagian }}" disabled id="berat-netto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_netto]" placeholder="0" readonly type="number" value="{{ $berat_netto_tf }}">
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
				<input autocomplete="off" class="berat-netto input-control form-control form-control-xl form-control-outlined" data-idx="{{ $no_bagian }}" id="berat-netto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_netto]" placeholder="0" readonly type="number" value="{{ $berat_netto_tf }}">
				{{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
			</div>
		</div>
	</div>
@endif
