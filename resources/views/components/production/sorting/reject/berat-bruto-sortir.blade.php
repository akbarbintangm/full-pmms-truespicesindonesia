@if ($berat_bruto_sorting == 0)
    <div class="form-group">
        <input data-idx="{{ $no_bagian }}" id="reject-berat-bruto-sorting-{{ $no_bagian }}" name="sortir[{{ $no_bagian }}][berat_bruto_sorting]" type="number"
            class="berat-bruto-sorting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_sorting }}">
    </div>
@else
    <div class="form-group">
        <input data-idx="{{ $no_bagian }}" id="reject-berat-bruto-sorting-{{ $no_bagian }}" name="sortir[{{ $no_bagian }}][berat_bruto_sorting]" type="number"
            class="berat-bruto-sorting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_sorting }}" readonly>
    </div>
@endif
