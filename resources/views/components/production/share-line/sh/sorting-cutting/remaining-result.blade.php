@if ($status == 'unprinted')
    {{-- <b class="remaining-result">{{ $total_weight }}</b> Kg --}}
    <div class="form-group">
        <div class="form-control-wrap">
            <div class="input-group mb-3">
                <input autocomplete="off" data-id="{{ $id }}" id="remaining-result-{{ $id }}" name="sh[{{ $id }}][remaining_result]" type="number"
                    class="remaining-result input-control input-reject-sorting-cutting-sh form-control form-control-xl form-control-outlined" placeholder="0" value="{{ $total_weight }}">
                {{-- <div class="input-group-append">
                    <span class="input-group-text" id="basic-addon2">Kg</span>
                </div> --}}
            </div>
        </div>
    </div>
@else
    @if ($total_berat_akhir != null)
        {{-- <b>{{ $total_berat }}</b> Kg + <b>{{ $total_berat_akhir }}</b> Kg --}}
        <div class="form-group">
            <div class="form-control-wrap">
                <div class="input-group mb-3">
                    <input autocomplete="off" data-id="{{ $id }}" id="remaining-result-{{ $id }}" name="sh[{{ $id }}][remaining_result]" type="number"
                        class="remaining-result input-control input-reject-sorting-cutting-sh form-control form-control-xl form-control-outlined" placeholder="0"
                        value="{{ $total_berat + $total_berat_akhir }}">
                    {{-- <div class="input-group-append">
                    <span class="input-group-text" id="basic-addon2">Kg</span>
                </div> --}}
                </div>
            </div>
        </div>
    @else
        <b>{{ $total_berat }}</b> Kg
    @endif
@endif
