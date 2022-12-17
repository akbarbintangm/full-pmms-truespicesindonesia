@if ($status == 'unprinted')
    @if ($sack_weight != null)
        <button class="btn btn-primary save-sh-finish" data-id="{{ $id }}" data-product="{{ $produk_bahan_baku }}" data-status="{{ $tab_status }}"><i class="icon ni ni-check"></i>
        @else
            <button class="btn btn-primary save-sh-finish" data-product="{{ $produk_bahan_baku }}" data-status="{{ $tab_status }}" disabled="disabled"><i class="icon ni ni-check"></i>
    @endif
@else
    <button class="btn btn-primary print-sh-finish print-sh" data-id="{{ $id }}" data-product="{{ $produk_bahan_baku }}" data-status="{{ $tab_status }}"><i
            class="icon ni ni-printer-fill"></i>
@endif
