@if ($status == 'unprinted')
    Simpan Data Terlebih Dahulu.
@else
    @for ($key = 0; $key < $hasil_bagi_karung; $key++)
        <button type="button" disabled class="clipboard-label{{ $key + 1 }} mb-1 btn btn-sm btn-outline-secondary">
            {{ $label_ultraviolet }}/{{ $key + 1 }}
        </button>
    @endfor
@endif
