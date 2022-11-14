@if ($status == 'unprinted')
    <button class="btn btn-primary save-sh-sorting-cutting" data-product="{{ $produk_bahan_baku }}" disabled="disabled"><i class="icon ni ni-check"></i>
    @else
        <button class="btn btn-primary print-sh-sorting-cutting" data-id="{{ $id }}"><i class="icon ni ni-print-fill"></i>
@endif
