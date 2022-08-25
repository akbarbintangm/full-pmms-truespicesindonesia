@if ($berat_keranjang_ultraviolet == 0)
    <div class="form-group">
        <input data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-ultraviolet-{{ $no_bagian }}" name="ultraviolet[{{ $no_bagian }}][berat_keranjang_ultraviolet]" type="number"
            class="berat-keranjang-ultraviolet input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_ultraviolet }}">
    </div>
@else
    <div class="form-group">
        <input data-idx="{{ $no_bagian }}" id="reject-berat-keranjang-ultraviolet-{{ $no_bagian }}" name="ultraviolet[{{ $no_bagian }}][berat_keranjang_ultraviolet]" type="number"
            class="berat-keranjang-ultraviolet input-control input-reject form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_keranjang_ultraviolet }}" readonly>
    </div>
@endif
