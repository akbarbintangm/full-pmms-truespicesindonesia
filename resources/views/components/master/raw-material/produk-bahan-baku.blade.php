<div class="card card-bordered">
    <ul class="link-list-opt">
        @php
            $explodedProductList = explode(',', $produk_bahan_baku);
        @endphp
        @foreach ($explodedProductList as $explodedProductLists)
            <li><a><span>{{ $explodedProductLists }}</span></a></li>
        @endforeach
    </ul>
</div>
