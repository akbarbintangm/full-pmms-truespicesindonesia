@if ($status == 'unprinted')
    <button class="btn btn-dark" disabled="disabled"><i class="icon ni ni-clipboard"></i></button>
    @else
        <button class="btn btn-dark copy-sh-sorting-cutting btn-copy" data-id="{{ $id }}"><i class="icon ni ni-clipboard"></i></button>
@endif
