<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="finish-berat-netto-cutting-{{ $id }}"
                name="sortir[{{ $id }}][berat_netto_cutting]" type="number" class="berat-netto-cutting input-control input-finish form-control form-control-xl form-control-outlined"
                placeholder="0" value="{{ $berat_netto_cutting }}" readonly>
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
