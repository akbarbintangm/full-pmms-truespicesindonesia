<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_keranjang_ultraviolet == 0)
                <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-ultraviolet-{{ $no_bagian }}"
                    name="ultraviolet[{{ $no_bagian }}][berat_keranjang_ultraviolet]" type="number"
                    class="berat-keranjang-ultraviolet input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="">
            @else
                <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-ultraviolet-{{ $no_bagian }}"
                    name="ultraviolet[{{ $no_bagian }}][berat_keranjang_ultraviolet]" type="number"
                    class="berat-keranjang-ultraviolet input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_ultraviolet }}"
                    readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
