@if ($status == 'unprinted')
    <button class="btn btn-primary save-sh-reject" data-id="{{ $id }}" data-product="{{ $produk_bahan_baku }}"><i class="icon ni ni-check"></i>
    @else
        @if ($total_berat_akhir != null)
            <button class="btn btn-primary save-sh-reject" data-id="{{ $id }}" data-product="{{ $produk_bahan_baku }}"><i class="icon ni ni-check"></i>
            @else
                <button class="btn btn-primary print-sh-reject print-sh" data-id="{{ $id }}" data-product="{{ $produk_bahan_baku }}"><i class="icon ni ni-printer-fill"></i>
        @endif
@endif
