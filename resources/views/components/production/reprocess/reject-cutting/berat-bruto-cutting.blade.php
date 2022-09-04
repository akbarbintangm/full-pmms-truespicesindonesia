@if ($berat_bruto_cutting == 0)
    <div class="form-group">
        <input data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-bruto-cutting-{{ $id }}" name="sortir[{{ $id }}][berat_bruto_cutting]" type="number"
            class="berat-bruto-cutting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_cutting }}">
    </div>
@else
    <div class="form-group">
        <input data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-bruto-cutting-{{ $id }}" name="sortir[{{ $id }}][berat_bruto_cutting]" type="number"
            class="berat-bruto-cutting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_cutting }}" readonly>
    </div>
@endif
