@if ($berat_bruto_sorting == 0)
    <div class="form-group">
        <input data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-bruto-sorting-{{ $id }}" name="sortir[{{ $id }}][berat_bruto_sorting]" type="number"
            class="berat-bruto-sorting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_sorting }}">
    </div>
@else
    <div class="form-group">
        <input data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-bruto-sorting-{{ $id }}" name="sortir[{{ $id }}][berat_bruto_sorting]" type="number"
            class="berat-bruto-sorting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_sorting }}" readonly>
    </div>
@endif
