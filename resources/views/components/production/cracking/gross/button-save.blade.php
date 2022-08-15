@if ($status == 1)
<a data-idx="{{ $no_bagian }}" id="gross-print-button-{{ $no_bagian }}"
    class="text-light printing btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em
        class="icon ni ni-check"></em></a>
@else
    @if (($berat_bruto_cracking != 0 || $berat_bruto_cracking != null))
    <a data-idx="{{ $no_bagian }}" id="gross-print-button-{{ $no_bagian }}"
        class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block"><em class="icon ni ni-check"></em></a>
    @else
    <a data-idx="{{ $no_bagian }}" id="gross-print-button-{{ $no_bagian }}"
        class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block disabled" disabled="disabled"><em
            class="icon ni ni-printer-fill"></em></a>
    @endif
@endif
