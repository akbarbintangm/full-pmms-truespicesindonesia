<select class="action-select form-control" aria-hidden="true" data-ui="xl" data-search="on">
    @if ($metode != null)
        @if ($metode == 1)
            <option value="plus" selected disabled>Tambah</option>
        @elseif ($metode == 2)
            <option value="minus" selected disabled>Kurang</option>
        @endif
    @else
        <option value="0" selected disabled>Aksi</option>
        <option value="plus">Tambahkan</option>
        <option value="minus">Kurangkan</option>
    @endif
</select>

<script>
    $('.action-select').select2({
        placeholder: 'Pilih Aksi'
    });
</script>
