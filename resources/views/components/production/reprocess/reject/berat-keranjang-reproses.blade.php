<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_keranjang_reproses == 0)
                <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-reproses-{{ $id }}" name="reproses[{{ $id }}][berat_keranjang_reproses]"
                    type="number" class="berat-keranjang-reproses input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_reproses }}">
            @else
                <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-reproses-{{ $id }}" name="reproses[{{ $id }}][berat_keranjang_reproses]"
                    type="number" class="berat-keranjang-reproses input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_reproses }}"
                    readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
