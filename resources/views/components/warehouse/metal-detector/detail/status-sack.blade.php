<div class="row">
    <div class="col-lg-12 mb-1 text-center">
        <strong>{{ $hasil_sampel }} Kg</strong>
    </div>
    <div class="col-lg-12">
        <div class="form-group">
            <div class="form-control-wrap">
                @if ($status_sack == '')
                    <select class="select-status select-status-sack form-control form-control-lg" data-search="on" data-ui="xl">
                        <option disabled>- Pilih Status -</option>
                        <option value="1" selected>Lolos</option>
                        <option value="2">Tidak Lolos</option>
                    </select>
                @else
                    <select class="select-status select-status-sack form-control form-control-lg" data-search="on" data-ui="xl" disabled>
                        <option disabled selected>
                            @if ($status_sack == 2)
                                Tidak Lolos
                            @elseif ($status_sack == 1)
                                Lolos
                            @else
                            @endif
                        </option>
                    </select>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    $('.select-status-sack').select2({
        placeholder: 'Pilih Status'
    });
</script>
