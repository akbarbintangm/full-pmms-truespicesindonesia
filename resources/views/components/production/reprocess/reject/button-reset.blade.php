@if ($status == 0 || $status == 1 || $status == 3)
    <a data-id="{{ $id }}" data-idx="{{ $no_bagian }}" class="btn-block btn btn-md btn-danger disabled btn-disabled" disabled="disabled">
        <em class="icon ni ni-undo"></em>
    </a>
@else
    @if ($transfer_finish_sorting == 1 || $transfer_reject_sorting == 1)
        <a data-id="{{ $id }}" data-idx="{{ $no_bagian }}" class="btn-block btn btn-md btn-danger disabled btn-disabled" disabled="disabled">
            <em class="icon ni ni-undo"></em>
        </a>
    @else
        <a data-id="{{ $id }}" data-idx="{{ $no_bagian }}" class="reset-selected-row btn-block btn btn-md btn-danger">
            <em class="icon ni ni-undo"></em>
        </a>
    @endif
@endif
