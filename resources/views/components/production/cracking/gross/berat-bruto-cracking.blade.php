<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_bruto_cracking == 0)
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="gross-berat-bruto-cracking-{{ $no_bagian }}" name="cracking[{{ $no_bagian }}][berat_bruto_cracking]" type="number"
                    class="berat-bruto-cracking input-control input-gross form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_cracking }}">
            @else
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="gross-berat-bruto-cracking-{{ $no_bagian }}" name="cracking[{{ $no_bagian }}][berat_bruto_cracking]" type="number"
                    class="berat-bruto-cracking input-control input-gross form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_cracking }}" readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
