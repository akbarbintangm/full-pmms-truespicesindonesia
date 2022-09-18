<input type="hidden" id="loop-delete" class="loop-delete" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" data-product="{{ $produk_bahan_baku }}" status-sorting="{{ $status_sorting }}" hidden>
<input type="hidden" id="print-value" class="print-value" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" data-product="{{ $produk_bahan_baku }}" status-sorting="{{ $status_sorting }}"
    hidden>
{{-- <b id="product-name-'{{ $id }}" class="product-name">{{ $produk_bahan_baku }}</b> --}}
<div class="form-group">
    <div class="form-control-wrap">
        @if ($produk_bahan_baku == 'Product UV Reject')
            <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-produk-bahan-baku-{{ $no_bagian }}"
                name="ultraviolet[{{ $no_bagian }}][produk_bahan_baku]" type="text"
                class="produk-bahan-baku product input-control input-reject form-control form-control-xl form-control-outlined" placeholder="Jamur UV">
        @else
            <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-produk-bahan-baku-{{ $no_bagian }}"
                name="ultraviolet[{{ $no_bagian }}][produk_bahan_baku]" type="text"
                class="produk-bahan-baku product input-control input-reject form-control form-control-xl form-control-outlined" placeholder="Jamur UV" value="{{ $produk_bahan_baku }}" readonly>
        @endif
    </div>
</div>
