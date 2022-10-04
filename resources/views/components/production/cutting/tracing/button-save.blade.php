@if ($status != 4)
    <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="tracing-print-button-{{ $id }}"
        class="text-light tracing-printed btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em class="icon ni ni-printer-fill"></em></button>
@else
    <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="tracing-print-button-{{ $id }}"
        class="text-light tracing-printing btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em class="icon ni ni-check"></em></button>
@endif
