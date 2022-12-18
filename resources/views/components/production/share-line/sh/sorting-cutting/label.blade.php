@if ($status == 'unprinted')
    Simpan Data Terlebih Dahulu.
    {{-- <div class="form-group">
        <div class="input-group">
            <input type="text" name="code-product" style="text-transform: uppercase" class="code-product form-control">
        </div>
    </div> --}}
@else
    <b class="clipboard-label">{{ $label_ultraviolet }}/{{ $no_bagian }}</b>
@endif
