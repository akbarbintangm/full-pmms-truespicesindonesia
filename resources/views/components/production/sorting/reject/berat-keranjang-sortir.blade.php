<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_keranjang_sorting == 0)
                <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-sorting-{{ $id }}" name="sortir[{{ $id }}][berat_keranjang_sorting]"
                    type="number" class="berat-keranjang-sorting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_sorting }}">
            @else
                <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-sorting-{{ $id }}" name="sortir[{{ $id }}][berat_keranjang_sorting]"
                    type="number" class="berat-keranjang-sorting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_sorting }}"
                    readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
