<select class="last-select form-control" aria-hidden="true" data-ui="xl" data-search="on">
    {{-- @if (!$produk_akhir)
        <option value="0" selected disabled>Produk</option> --}}
    @if ($produk_akhir)
        <option value="{{ $produk_akhir }}" selected disabled>{{ $produk_akhir }}</option>
    @elseif($last_product)
        <option value="0" selected disabled>Produk</option>
        @foreach ($last_product as $last_product)
            <option data-product="{{ $last_product->produk_bahan_baku }}" value="{{ $last_product->id }}">{{ $last_product->produk_bahan_baku }}</option>
        @endforeach
    @endif
</select>

<script>
    $('.last-select').select2({
        placeholder: 'Pilih Produk'
    });
</script>
