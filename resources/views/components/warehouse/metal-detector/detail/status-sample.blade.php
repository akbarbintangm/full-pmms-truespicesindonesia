<div class="row">
    <div class="col-lg-12 mb-1 text-center">
        <strong>
            @if ($sampel == 0)
                Tanpa Sampel
            @else
                {{ $sampel }} Kg
            @endif
        </strong>
    </div>
    <div class="col-lg-12">
        <div class="form-group">
            <div class="form-control-wrap">
                @if ($status_sample == '')
                    <select class="select-status select-status-sample form-control form-control-lg" data-search="on" data-ui="xl">
                        <option disabled>- Pilih Status -</option>
                        <option value="1" selected>Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                @else
                    <select class="select-status select-status-sample form-control form-control-lg" data-search="on" data-ui="xl" disabled>
                        <option disabled selected>
                            @if ($status_sample == 0)
                                Tidak Lolos
                            @else
                                Lolos
                            @endif
                        </option>
                    </select>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    $('.select-status-sample').select2({
        placeholder: 'Pilih Status'
    });
</script>
