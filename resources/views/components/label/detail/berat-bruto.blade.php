@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	<div class="form-group">
		<div class="form-control-wrap">
			<div class="input-group mb-3">
				@if ($berat_bruto == 0 || '')
					{{-- <input autocomplete="off" data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}"
            name="label[{{ $no_bagian }}][berat_bruto]" type="number"
            class="form-control form-control-xl form-control-outlined berat-bruto" placeholder="0"
            value="{{ $berat_bruto }}"> --}}
					<input autocomplete="off" class="form-control form-control-xl form-control-outlined berat-bruto disabled" data-idx="{{ $no_bagian }}" disabled id="berat-bruto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_bruto]" placeholder="0" type="number" value="">
				@else
					<input autocomplete="off" class="form-control form-control-xl form-control-outlined berat-bruto disabled" data-idx="{{ $no_bagian }}" disabled id="berat-bruto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_bruto]" placeholder="0" readonly type="number" value="{{ $berat_bruto }}">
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
				@if ($berat_bruto == 0 || '')
					{{-- <input autocomplete="off" data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_bruto]" type="number"
                    class="form-control form-control-xl form-control-outlined berat-bruto" placeholder="0" value="{{ $berat_bruto }}"> --}}
					<input autocomplete="off" class="form-control form-control-xl form-control-outlined berat-bruto" data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_bruto]" placeholder="0" type="number" value="">
				@else
					<input autocomplete="off" class="form-control form-control-xl form-control-outlined berat-bruto" data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_bruto]" placeholder="0" readonly type="number" value="{{ $berat_bruto }}">
				@endif
				{{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
			</div>
		</div>
	</div>
@endif
