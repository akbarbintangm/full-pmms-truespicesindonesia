<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_keranjang_ultraviolet != 0)
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-cart-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-cart-weight]" type="number"
                    class="product-cart-weight input-control input-cart form-control form-control-md form-control-outlined" placeholder="0" value="{{ $berat_keranjang_ultraviolet }}" readonly>
            @else
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-cart-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-cart-weight]" type="number"
                    class="product-cart-weight input-control input-cart form-control form-control-md form-control-outlined" placeholder="0">
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
