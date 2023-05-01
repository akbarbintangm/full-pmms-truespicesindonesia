@if ($status == 'unprinted')
    <button class="btn btn-primary save-sh-sorting-cutting" data-id="{{ $id }}"
        data-product="{{ $produk_bahan_baku }}"><i class="icon ni ni-check"></i></button>
@else
    @if ($total_weight == $total_berat || $total_berat == null)
        <button class="btn btn-primary save-sh-sorting-cutting" data-id="{{ $id }}"
            data-product="{{ $produk_bahan_baku }}"><i class="icon ni ni-check"></i></button>
    @else
        <button class="btn btn-primary print-sh-sorting-cutting print-sh" data-id="{{ $id }}"
            data-product="{{ $produk_bahan_baku }}"><i class="icon ni ni-printer-fill"></i></button>
    @endif
@endif
