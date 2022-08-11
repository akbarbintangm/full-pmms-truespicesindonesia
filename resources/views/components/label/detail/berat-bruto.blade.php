<div class="form-group">
    <div class="form-control-wrap">
        @if ($berat_bruto == 0)
            <input data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_bruto]" type="number" class="form-control form-control-xl form-control-outlined berat-bruto" placeholder="0" value="{{ $berat_bruto }}">
        @else
            <input data-idx="{{ $no_bagian }}" id="berat-bruto-{{ $no_bagian }}" name="label[{{ $no_bagian }}][berat_bruto]" type="number" class="form-control form-control-xl form-control-outlined berat-bruto" placeholder="0" readonly value="{{ $berat_bruto }}">
        @endif
    </div>
</div>
