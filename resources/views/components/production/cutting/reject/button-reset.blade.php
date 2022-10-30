@if ($status == 0 || $status == 2 || $status == 3 || $status == 4 || $status == 5 || $status == 6 || $status == 99)
    <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" class="btn-block btn btn-md btn-danger disabled btn-disabled" disabled="disabled">
        <em class="icon ni ni-undo"></em>
    </button>
@else
    <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" class="reset-selected-row btn-block btn btn-md btn-danger">
        <em class="icon ni ni-undo"></em>
    </button>
@endif
