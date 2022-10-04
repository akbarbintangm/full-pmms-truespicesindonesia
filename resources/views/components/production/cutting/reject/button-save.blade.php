@if ($status == 0 || $status == 2 || $status == 3 || $status == 4 || $status == 99)
    <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $id }}" class="text-light printing btn btn-md btn-primary mb-3 text-right btn-block disabled"
        disabled="disabled"><em class="icon ni ni-check"></em></button>
@else
    @if ($berat_bruto_cutting != 0 || $berat_bruto_cutting != null)
        <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $id }}" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block"><em
                class="icon ni ni-check"></em></button>
    @else
        <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $id }}"
            class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em class="icon ni ni-printer-fill"></em></button>
    @endif
@endif
