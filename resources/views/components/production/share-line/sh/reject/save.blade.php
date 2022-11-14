@if ($status == 'unprinted')
    <button class="btn btn-primary save-sh-reject" data-product="{{ $produk_bahan_baku }}" disabled="disabled"><i class="icon ni ni-check"></i>
    @else
        <button class="btn btn-primary print-sh-reject" data-id="{{ $id }}"><i class="icon ni ni-print-fill"></i>
@endif
