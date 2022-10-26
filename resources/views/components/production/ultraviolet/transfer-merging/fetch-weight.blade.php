<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_bruto_ultraviolet != 0)
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-fetch-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-fetch-weight]" type="number"
                    class="product-fetch-weight input-control input-fetch form-control form-control-md form-control-outlined" placeholder="0" value="{{ $berat_bruto_ultraviolet }}" readonly>
            @else
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-fetch-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-fetch-weight]" type="number"
                    class="product-fetch-weight input-control input-fetch form-control form-control-md form-control-outlined" placeholder="0">
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
