@if ($status == 'unprinted')
    <button class="btn btn-dark" disabled="disabled"><i class="icon ni ni-clipboard"></i>
    @else
        <button class="btn btn-dark copy-sh-sorting-cutting" data-id="{{ $id }}"><i class="icon ni ni-clipboard"></i>
@endif
