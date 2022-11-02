@if ($berat_bruto_ultraviolet == 0 || $berat_bruto_ultraviolet == null)
    <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $no_bagian }}"
        class="text-light printed-reject {{-- printed --}} btn btn-md btn-primary mb-3 text-right btn-block"><em class="icon ni ni-check"></em></button>
@else
    @if ($label_ultraviolet != null || $label_ultraviolet_barcode != null)
        <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $no_bagian }}"
            class="text-light printed-reject {{-- printed --}} btn btn-md btn-primary mb-3 text-right btn-block"><em class="icon ni ni-printer-fill"></em></button>
    @else
        <button data-id="{{ $id }}" data-idx="{{ $no_bagian }}" id="reject-print-button-{{ $no_bagian }}"
            class="text-light printed-reject {{-- printed --}} btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em class="icon ni ni-printer-fill"></em></button>
    @endif
@endif
