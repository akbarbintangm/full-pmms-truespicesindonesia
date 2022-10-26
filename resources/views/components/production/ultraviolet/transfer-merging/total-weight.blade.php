<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_netto_ultraviolet != null || $total_berat != null)
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-total-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-total-weight]" type="number"
                    class="product-total-weight input-control input-transfer form-control form-control-md form-control-outlined" placeholder="0" value="{{ $total_weight }}" readonly>
            @else
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-total-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-total-weight]" type="number"
                    class="product-total-weight input-control input-transfer form-control form-control-md form-control-outlined" placeholder="0" readonly>
            @endif

            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
