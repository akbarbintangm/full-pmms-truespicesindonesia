<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($berat_netto_ultraviolet != 0)
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-netto-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-netto-weight]" type="number"
                    class="product-netto-weight input-control input-netto form-control form-control-md form-control-outlined" placeholder="0" value="{{ $berat_netto_ultraviolet }}" readonly>
            @else
                <input autocomplete="off" {{-- data-id="{{ $id }}" data-idx="{{ $no_bagian }}" --}} id="product-netto-weight-{{-- {{ $id }} --}}" name="transfer[{{-- {{ $id }} --}}][product-netto-weight]" type="number"
                    class="product-netto-weight input-control input-netto form-control form-control-md form-control-outlined" placeholder="0" readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
