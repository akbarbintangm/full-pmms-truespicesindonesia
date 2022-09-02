@if ($berat_keranjang_cutting == 0)
    <div class="form-group">
        <input data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-sorting-{{ $id }}" name="sortir[{{ $id }}][berat_keranjang_cutting]"
            type="number" class="berat-keranjang-sorting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_cutting }}">
    </div>
@else
    <div class="form-group">
        <input data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-sorting-{{ $id }}" name="sortir[{{ $id }}][berat_keranjang_cutting]"
            type="number" class="berat-keranjang-sorting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_cutting }}"
            readonly>
    </div>
@endif
