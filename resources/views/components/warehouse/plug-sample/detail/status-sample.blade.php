@if ($sampel != '')
    <select aria-hidden="true" class="select-status-sample form-control form-control-lg" data-search="on" data-ui="xl" disabled>
        @if ($sampel == 0)
            <option disabled selected value="{{ $sampel }}">Tanpa Sample</option>
        @else
            <option disabled selected value="{{ $sampel }}">{{ $sampel }} Kg</option>
        @endif
    </select>
@else
    <select aria-hidden="true" class="select-status-sample form-control form-control-lg" data-search="on" data-ui="xl">
        <option disabled selected>- Pilih Berat -</option>
        <option value="0.1">0.1 Kg</option>
        <option value="0.2">0.2 Kg</option>
        <option value="0.04">0.04 Kg</option>
        <option value="0.05">0.05 Kg</option>
        <option disabled></option>
        <option value="0">Tanpa Sample</option>
    </select>
@endif

<script>
    $('.select-status-sample').select2({
        placeholder: 'Pilih Berat'
    });
</script>
