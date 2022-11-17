@if ($status == 'unprinted')
    Simpan Data Terlebih Dahulu.
@else
    <b class="clipboard-label">
        @for ($key = 0; $key < $hasil_bagi_karung; $key++)
            {{ $label_ultraviolet }}/{{ $key + 1 }} <br>
        @endfor
    </b>
@endif
