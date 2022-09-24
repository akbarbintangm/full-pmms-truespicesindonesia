@if ($status == 1)
    <button data-idx="{{ $no_bagian }}" id="print-button-{{ $no_bagian }}" class="text-light printing btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em
            class="icon ni ni-check"></em></button>
@else
    @if ($berat_kusam != 0 || $berat_kusam != null || ($berat_tidak_kusam != 0 || $berat_tidak_kusam != null))
        <button data-idx="{{ $no_bagian }}" id="print-button-{{ $no_bagian }}" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block"><em class="icon ni ni-check"></em></button>
    @else
        <button data-idx="{{ $no_bagian }}" id="print-button-{{ $no_bagian }}" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em
                class="icon ni ni-printer-fill"></em></button>
    @endif
@endif
