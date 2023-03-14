@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	@if ($berat_sak == null || $berat_sak == 0 || $berat_sak == '' || $berat_sak == ' ')
		<div class="form-group">
			<div class="form-control-wrap">
				<div class="input-group mb-3">
					<input class="form-control form-control-xl form-control-outlined berat-sak disabled" data-idx="{{ $no_bagian }}" disabled id="berat-sak-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_sak]" placeholder="0" type="number">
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
					<input class="form-control form-control-xl form-control-outlined berat-sak disabled" data-idx="{{ $no_bagian }}" disabled id="berat-sak-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_sak]" placeholder="0" readonly type="number" value="{{ $berat_sak }}">
					{{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
				</div>
			</div>
		</div>
	@endif
@else
	@if ($berat_sak == null || $berat_sak == 0 || $berat_sak == '' || $berat_sak == ' ')
		<div class="form-group">
			<div class="form-control-wrap">
				<div class="input-group mb-3">
					<input class="form-control form-control-xl form-control-outlined berat-sak" data-idx="{{ $no_bagian }}" id="berat-sak-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_sak]" placeholder="0" type="number">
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
					<input class="form-control form-control-xl form-control-outlined berat-sak" data-idx="{{ $no_bagian }}" id="berat-sak-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_sak]" placeholder="0" readonly type="number" value="{{ $berat_sak }}">
					{{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
				</div>
			</div>
		</div>
	@endif
@endif
