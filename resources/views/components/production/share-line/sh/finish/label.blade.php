@if ($status == 'unprinted')
    Simpan Data Terlebih Dahulu.
    {{-- <div class="form-group">
        <div class="input-group">
            <input type="text" name="code-product" style="text-transform: uppercase" class="code-product form-control">
        </div>
    </div> --}}
@else
    @for ($key = 0; $key < $hasil_bagi_karung; $key++)
        <button type="button" disabled class="clipboard-label{{ $key + 1 }} mb-1 btn btn-sm btn-outline-secondary">
            {{ $label_ultraviolet }}/{{ $key + 1 }}
        </button>
    @endfor
@endif
