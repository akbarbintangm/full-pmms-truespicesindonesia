@if ($sampel != null || $sampel != 0)
    <select aria-hidden="true" class="select-status-sample form-control form-control-lg" data-search="on" data-ui="xl" disabled>
        <option disabled selected value="{{ $sampel }}">{{ $sampel }} Kg</option>
    </select>
@else
    <select aria-hidden="true" class="select-status-sample form-control form-control-lg" data-search="on" data-ui="xl">
        <option disabled selected>- Pilih Berat -</option>
        <option value="0.01">0.1 Kg</option>
        <option value="0.02">0.2 Kg</option>
        <option value="0.04">0.4 Kg</option>
    </select>
@endif

<script>
    $('.select-status-sample').select2({
        placeholder: 'Pilih Berat'
    });
</script>
