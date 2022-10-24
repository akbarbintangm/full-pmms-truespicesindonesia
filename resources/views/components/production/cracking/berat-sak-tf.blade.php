<div class="form-group">
    <div class="form-control-wrap">
        <div class="input-group mb-3">
            @if ($status == 0)
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="net-berat-sak-tf-{{ $no_bagian }}" name="cracking[{{ $no_bagian }}][berat_sak_tf_cracking]" type="number"
                    class="berat-sak-tf input-control input-net form-control form-control-xl form-control-outlined" placeholder="0" {{-- value="{{ $berat_sak_tf_cracking }}" readonly --}}>
                {{-- @elseif ($status == 0 && $berat_netto_cracking != null)
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="net-berat-sak-tf-{{ $no_bagian }}" name="cracking[{{ $no_bagian }}][berat_sak_tf_cracking]" type="number"
                    class="berat-sak-tf input-control input-net form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_sak_tf_cracking }}" readonly>
            --}}
            @else
                <input autocomplete="off" data-idx="{{ $no_bagian }}" id="net-berat-sak-tf-{{ $no_bagian }}" name="cracking[{{ $no_bagian }}][berat_sak_tf_cracking]" type="number"
                    class="berat-sak-tf input-control input-net form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $berat_sak_tf_cracking }}" readonly>
            @endif
            {{-- <div class="input-group-append">
                <span class="input-group-text" id="basic-addon2">Kg</span>
            </div> --}}
        </div>
    </div>
</div>
