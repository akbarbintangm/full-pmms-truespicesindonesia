<div class="form-group">
    {{-- @if ($berat_kusam == '') --}}
    <input data-idx="{{ $no_bagian }}" id="berat-kusam-{{ $no_bagian }}"
        name="pre_cracking[{{ $no_bagian }}][berat_kusam]" type="number"
        class="berat-kusam input-control form-control form-control-xl form-control-outlined" placeholder="0"
        value="{{ $berat_kusam }}">
    {{-- @else
    <input data-idx="{{ $no_bagian }}" id="berat-kusam-{{ $no_bagian }}" name="pre_cracking[{{ $no_bagian }}][berat_kusam]"
        type="number" class="berat-kusam input-control form-control form-control-xl form-control-outlined" placeholder="0"
        value="{{ $berat_kusam }}" readonly>
    @endif --}}
</div>
