<div class="form-group">
    @if ($berat_bruto_tf == 0)
    <input data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_bruto]"
        type="number" class="berat-bruto input-control form-control form-control-xl form-control-outlined" placeholder="0"
        value="{{ $berat_bruto_tf }}">
    @else
    <input data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="transfer[{{ $no_bagian }}][berat_bruto]"
        type="number" class="berat-bruto input-control form-control form-control-xl form-control-outlined" placeholder="0"
        value="{{ $berat_bruto_tf }}" readonly>
    @endif

</div>
