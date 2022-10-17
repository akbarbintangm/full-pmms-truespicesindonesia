<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            <input autocomplete="off" data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-susut-cutting-{{ $id }}"
                name="cutting[{{ $id }}][susut_cutting]" type="number" class="susut-cutting input-control input-reject form-control form-control-xl form-control-outlined"
                placeholder="0" value="{{ $susut_cutting }}" readonly>
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
