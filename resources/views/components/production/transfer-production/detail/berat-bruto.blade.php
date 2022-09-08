<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_bruto_tf == 0)
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_bruto]" type="number"
                    class="berat-bruto input-control form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_tf }}">
            @else
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_bruto]" type="number"
                    class="berat-bruto input-control form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_tf }}" readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
