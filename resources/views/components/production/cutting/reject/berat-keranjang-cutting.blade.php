<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_keranjang_cutting == 0)
                <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-cutting-{{ $id }}" name="sortir[{{ $id }}][berat_keranjang_cutting]"
                    type="number" class="berat-keranjang-cutting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_cutting }}">
            @else
                <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-cutting-{{ $id }}" name="sortir[{{ $id }}][berat_keranjang_cutting]"
                    type="number" class="berat-keranjang-cutting input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_cutting }}"
                    readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
