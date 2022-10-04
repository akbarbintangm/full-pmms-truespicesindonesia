<select class="finish-select form-control" aria-hidden="true" data-ui="xl" data-search="on">
    @foreach ($produk_cutting as $produk_cutting)
        <option value="{{ $produk_cutting->produk_bahan_baku }}">{{ $produk_cutting->produk_bahan_baku }}</option>
    @endforeach
</select>

<script>
    $('.finish-select').select2({
        placeholder: 'Pilih Finish'
    });
</script>
