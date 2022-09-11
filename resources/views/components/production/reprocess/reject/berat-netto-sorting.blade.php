<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-berat-netto-sorting-{{ $id }}"
                name="sorting[{{ $id }}][berat_netto_sorting]" type="number" class="berat-netto-sorting input-control input-reject form-control form-control-xl form-control-outlined"
                placeholder="0" value="{{ $data }}" readonly>
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
