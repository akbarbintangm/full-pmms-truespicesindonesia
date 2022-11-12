@if ($sample != null || $total_sample != null)
    <select class="sample-select form-control" aria-hidden="true" data-ui="xl" data-search="on">
        <option value="{{ $sample }}" disabled selected>{{ $sample }} Kg</option>
    </select>
@else
    <select class="sample-select form-control" aria-hidden="true" data-ui="xl" data-search="on">
        <option value="0" disabled selected>Pilih Sample</option>
        <option value="0">Tanpa Sample</option>
        <option value="0.04">0,04 Kg</option>
        <option value="0.1">0,1 Kg</option>
        <option value="0.2">0,2 Kg</option>
    </select>
@endif


<script>
    $('.sample-select').select2({
        placeholder: 'Pilih Berat Sample'
    });
</script>
