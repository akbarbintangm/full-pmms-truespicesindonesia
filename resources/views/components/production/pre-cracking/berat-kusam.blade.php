<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_kusam == 0)
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="berat-kusam-{{ $no_bagian }}" name="pre_cracking[{{ $no_bagian }}][berat_kusam]" type="number"
                    class="berat-kusam input-control form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_kusam }}">
            @else
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="berat-kusam-{{ $no_bagian }}" name="pre_cracking[{{ $no_bagian }}][berat_kusam]" type="number"
                    class="berat-kusam input-control form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_kusam }}" readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
