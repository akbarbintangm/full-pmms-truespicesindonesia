@if ($status == 0 || $status == 2 || $status == 3 || $status == 4 || $status == 99)
    <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-view-print-button-{{ $id }}"
        class="text-light printing btn btn-md btn-primary mb-3 text-right btn-block" disabled="disabled"><em class="icon ni ni-check"></em></button>
@else
    <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-view-print-button-{{ $id }}"
        class="text-light reject-view-printed btn btn-md btn-primary mb-3 text-right btn-block" disabled="disabled"><em class="icon ni ni-check"></em></button>
@endif
