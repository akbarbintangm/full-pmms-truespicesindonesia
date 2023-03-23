@if ($status != 0)
	<button class="btn btn-dark btn-lg btn-disabled" disabled><i class="ni ni-printer-fill"></i></button>
@else
	@if ($id_plug_sample_in_ultraviolet == $id || $id_plug_sample_in_ultraviolet != null)
		<button class="print-detail-sample btn btn-dark btn-lg" data-id-ultraviolet="{{ $id_ultraviolet }}" data-id="{{ $id }}"><i class="ni ni-printer-fill"></i></button>
	@else
		<button class="print-detail-sample btn btn-dark btn-lg btn-disabled" disabled><i class="ni ni-printer-fill"></i></button>
	@endif
@endif

{{-- <li>
    <div class="drodown">
        <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                @if ($status != 0)
                    <li>
                        <a class="justify"><span><em class="icon ni ni-alert-c mr-2"></em>Tidak Ada Aksi Untuk Sample QC ini.</span></a>
                    </li>
                @else
                    @if ($id_plug_sample_in_ultraviolet == $id || $id_plug_sample_in_ultraviolet != null)
                        <li>
                            <a class="justify" data-id-ultraviolet="{{ $id_ultraviolet }}" data-id="{{ $id }}" data-toggle="modal" data-target="#modal-sh-rapid-uv"><span><em class="icon ni ni-eye mr-2"></em>View Detail</span></a>
                        </li>
                        <li>
                            <a class="print-detail-sample justify" data-id-ultraviolet="{{ $id_ultraviolet }}" data-id="{{ $id }}"><span><em class="icon ni ni-printer mr-2" ></em>Print</span></a>
                        </li>
                    @else
                        <li>
                            <a class="justify"><span><em class="icon ni ni-alert-c mr-2"></em>Selesaikan Sample QC terlebih dahulu.</span></a>
                        </li>
                    @endif
                @endif
            </ul>
        </div>
    </div>
</li> --}}
