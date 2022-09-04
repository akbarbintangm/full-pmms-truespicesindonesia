@if ($berat_keranjang_sorting == 0)
    <div class="form-group">
        <input data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="finish-berat-keranjang-sorting-{{ $id }}" name="sortir[{{ $id }}][berat_keranjang_sorting]"
            type="number" class="berat-keranjang-sorting input-control input-finish form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_sorting }}">
    </div>
@else
    <div class="form-group">
        <input data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="finish-berat-keranjang-sorting-{{ $id }}" name="sortir[{{ $id }}][berat_keranjang_sorting]"
            type="number" class="berat-keranjang-sorting input-control input-finish form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_sorting }}"
            readonly>
    </div>
@endif
