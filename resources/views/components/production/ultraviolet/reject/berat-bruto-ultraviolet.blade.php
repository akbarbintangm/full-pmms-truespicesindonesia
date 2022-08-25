@if ($berat_bruto_ultraviolet == 0)
    <div class="form-group">
        <input data-idx="{{ $no_bagian }}" id="reject-berat-bruto-ultraviolet-{{ $no_bagian }}" name="ultraviolet[{{ $no_bagian }}][berat_bruto_ultraviolet]" type="number"
            class="berat-bruto-ultraviolet input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_ultraviolet }}">
    </div>
@else
    <div class="form-group">
        <input data-idx="{{ $no_bagian }}" id="reject-berat-bruto-ultraviolet-{{ $no_bagian }}" name="ultraviolet[{{ $no_bagian }}][berat_bruto_ultraviolet]" type="number"
            class="berat-bruto-ultraviolet input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_bruto_ultraviolet }}" readonly>
    </div>
@endif
