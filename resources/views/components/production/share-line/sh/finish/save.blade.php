@if ($status == 'unprinted')
    <button class="btn btn-primary save-sh-finish" data-product="{{ $produk_bahan_baku }}" disabled="disabled"><i class="icon ni ni-check"></i>
    @else
        <button class="btn btn-primary print-sh-finish" data-id="{{ $id }}"><i class="icon ni ni-print-fill"></i>
@endif
