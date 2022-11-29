{{-- <div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-netto-ultraviolet-{{ $no_bagian }}"
                name="ultraviolet[{{ $no_bagian }}][berat_netto_ultraviolet]" type="number"
                class="berat-netto-ultraviolet input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_netto_ultraviolet }}" readonly>
            <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div>
        </div>
    </div>
</div> --}}

@if ($susut_before_ultraviolet == $susut_ultraviolet)
    <span class="badge badge-circle badge-danger text-light">
        Belum Terisi
    </span>
@elseif ($susut_before_ultraviolet != $susut_ultraviolet)
    <span class="badge badge-circle badge-success text-dark">
        Sudah Terisi
    </span>
@elseif ($susut_ultraviolet < 0)
    <span class="badge badge-circle badge-success text-dark">
        Sudah Terisi
    </span>
@else
    <span class="badge badge-circle badge-success text-dark">
        Sudah Terisi
    </span>
@endif
