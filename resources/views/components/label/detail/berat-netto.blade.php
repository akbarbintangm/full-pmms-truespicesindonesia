@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	<div class="form-group">
		<div class="form-control-wrap">
			<div class="input-group mb-3">
				<input autocomplete="off" class="form-control form-control-xl form-control-outlined berat-netto disabled" disabled data-idx="{{ $no_bagian }}" id="berat-netto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_netto]" placeholder="0" readonly type="number" value="{{ $berat_netto }}">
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
				<input autocomplete="off" class="form-control form-control-xl form-control-outlined berat-netto" data-idx="{{ $no_bagian }}" id="berat-netto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_netto]" placeholder="0" readonly type="number" value="{{ $berat_netto }}">
				{{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
			</div>
		</div>
	</div>
@endif
