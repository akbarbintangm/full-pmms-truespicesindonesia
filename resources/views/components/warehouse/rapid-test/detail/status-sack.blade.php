@if ($status_sack == '' || $status_sack == 10)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" readonly type="number">
@elseif($status_sack == 0)
    <input class="form-control form-control-lg w-100 input-weight-rapid-test" placeholder="0 Kg" type="number">
@elseif($status_sack == 99)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" readonly type="number" value="{{ $sack_weight }}">
@elseif($status_sack == 1)
    <input class="form-control form-control-lg w-100" placeholder="0 Kg" readonly type="number" value="{{ $hasil_sampel }}">
@endif
{{-- <div class="row">
    <div class="col-lg-12 mb-1 text-center">
        <strong>{{ $hasil_sampel }} Kg</strong>
    </div>
    <div class="col-lg-12">
        <div class="form-group">
            <div class="form-control-wrap">
                @if ($status_sack == '')
                    <select class="select-status select-status-sack form-control form-control-lg" data-search="on" data-ui="xl">
                        <option disabled selected>- Pilih Status -</option>
                        <option value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                @else
                    <select class="select-status select-status-sack form-control form-control-lg" data-search="on" data-ui="xl" disabled>
                        <option disabled selected>
                            @if ($status_sack == 0)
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
</div> --}}

{{-- <script>
    $('.select-status-sack').select2({
        placeholder: 'Pilih Status'
    });
</script> --}}
