@if ($status == 1 || $status == 2 || $status == 3 || $status == 9)
    <a data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $id }}" class="text-light printing btn btn-md btn-primary mb-3 text-right btn-block disabled"
        disabled="disabled"><em class="icon ni ni-check"></em></a>
@else
    @if ($berat_bruto_sorting != 0 || $berat_bruto_sorting != null)
        <a data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $id }}" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block"><em
                class="icon ni ni-check"></em></a>
    @else
        <a data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $id }}"
            class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em class="icon ni ni-printer-fill"></em></a>
    @endif
@endif
