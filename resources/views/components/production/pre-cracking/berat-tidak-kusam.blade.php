<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_tidak_kusam == 0)
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="berat-tidak-kusam-{{ $no_bagian }}" name="pre_cracking[{{ $no_bagian }}][berat_tidak_kusam]" type="number"
                    class="berat-tidak-kusam input-control form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_tidak_kusam }}">
            @else
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="berat-tidak-kusam-{{ $no_bagian }}" name="pre_cracking[{{ $no_bagian }}][berat_tidak_kusam]" type="number"
                    class="berat-tidak-kusam input-control form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_tidak_kusam }}" readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
