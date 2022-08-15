@if ($berat_bruto_cracking == 0)
    <div class="form-group">
        <input data-idx="{{ $no_bagian }}" id="net-berat-bruto-cracking-{{ $no_bagian }}"
            name="cracking[{{ $no_bagian }}][berat_bruto_cracking]" type="number"
            class="berat-bruto-cracking input-control input-net form-control form-control-xl form-control-outlined" placeholder="0"
            value="{{ $berat_bruto_cracking }}">
    </div>
@else
    <div class="form-group">
        <input data-idx="{{ $no_bagian }}" id="net-berat-bruto-cracking-{{ $no_bagian }}"
            name="cracking[{{ $no_bagian }}][berat_bruto_cracking]" type="number"
            class="berat-bruto-cracking input-control input-net form-control form-control-xl form-control-outlined" placeholder="0"
            value="{{ $berat_bruto_cracking }}" readonly>
    </div>
@endif
