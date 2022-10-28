<select class="first-select form-control" aria-hidden="true" data-ui="xl" data-search="on">
    {{-- @if (!$produk_awal)
        <option value="0" selected disabled>Produk</option> --}}
    @if ($produk_awal)
        <option value="{{ $produk_awal }}" selected disabled>{{ $produk_awal }}</option>
    @elseif($first_product)
        <option value="0" selected disabled>Produk</option>
        @foreach ($first_product as $first_product)
            <option data-product="{{ $first_product->produk_bahan_baku }}" value="{{ $first_product->id }}">{{ $first_product->produk_bahan_baku }}</option>
        @endforeach
    @endif
</select>

<script>
    $('.first-select').select2({
        placeholder: 'Pilih Produk'
    });
</script>
