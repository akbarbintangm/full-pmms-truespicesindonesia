@if ($status == 'unprinted')
    <button class="btn btn-danger btn-disabled disabled" data-status="{{ $tab_status }}" disabled="disabled"><i class="icon ni ni-undo"></i>
    @else
        @if ($status_ultraviolet == 0)
            <button class="btn btn-danger delete-sh-finish delete-sh" data-id="{{ $id }}" data-status="{{ $tab_status }}"><i class="icon ni ni-undo"></i>
            @else
                <button class="btn btn-danger btn-disabled" disabled><i class="icon ni ni-undo"></i>
        @endif
@endif
