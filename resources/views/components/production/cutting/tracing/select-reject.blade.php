<select class="reject-select form-control" aria-hidden="true" data-ui="xl" data-search="on">
    <option value="0" selected>Tanpa Produk</option>
    @foreach ($produk_cutting as $produk_cutting)
        <option value="{{ $produk_cutting->produk_bahan_baku }}">{{ $produk_cutting->produk_bahan_baku }}</option>
    @endforeach
</select>

<script>
    $('.reject-select').select2({
        placeholder: 'Pilih Reject'
    });
</script>
