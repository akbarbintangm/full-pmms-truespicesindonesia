@if ($status == 'unprinted')
    <button class="btn btn-danger btn-disabled disabled" disabled="disabled"><i class="icon ni ni-undo"></i>
    @else
        <button class="btn btn-danger delete-sh-sorting-cutting delete-sh" data-id="{{ $id }}"><i class="icon ni ni-undo"></i>
@endif
