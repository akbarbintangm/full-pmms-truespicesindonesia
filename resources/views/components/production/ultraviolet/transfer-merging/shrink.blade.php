<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($susut_ultraviolet != 0)
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-shrink-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-shrink-weight]" type="number"
                    class="product-shrink-weight input-control input-shrink form-control form-control-md form-control-outlined" placeholder="0" value="{{ $susut_ultraviolet }}" readonly>
            @else
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-shrink-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-shrink-weight]" type="number"
                    class="product-shrink-weight input-control input-shrink form-control form-control-md form-control-outlined" placeholder="0" readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
