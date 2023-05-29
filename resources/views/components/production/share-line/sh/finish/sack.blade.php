@if ($status == 'unprinted')
    @if ($sack_weight != null)
        <b>{{ $sack_weight }}</b> Kg
    @else
        <select name="sack-deviation" class="form-select sack-deviation-select form-control" id="">
            <option value="0.00" selected disabled>Pilih Berat Sak</option>
            <optgroup label="Bunga Pala / Mace"></optgroup>
            <option value="10.00">10 Kg</option>
            <option value="10.04">10,04 Kg</option>
            <optgroup label="Nutmeg Fruit"></optgroup>
            <option value="10.05">10,05 Kg</option>
            <optgroup label="Shell"></optgroup>
            <option value="15.00">15 Kg</option>
            <optgroup label="Pala"></optgroup>
            <option value="25.10">25,1 Kg</option>
            <option value="50.20">50,2 Kg</option>
        </select>
    @endif
@else
    <b>{{ $ketentuan_karung }}</b> Kg
@endif

<script>
    $('.sack-deviation-select').select2({
        placeholder: 'Pilih Berat Karung'
    });
</script>
