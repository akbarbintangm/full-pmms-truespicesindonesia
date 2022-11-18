@if ($status == 'unprinted')
    <button class="btn btn-dark btn-sm" disabled="disabled"><i class="icon ni ni-clipboard"></i>
    @else
    @for ($key = 0; $key < $hasil_bagi_karung; $key++)
        <button class="btn btn-dark btn-sm copy-sh-finish btn-copy mb-1" data-id="{{ $id }}"><i class="icon ni ni-clipboard"></i>
    @endfor

@endif
