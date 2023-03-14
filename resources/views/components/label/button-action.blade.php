@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	<li>
		<div class="drodown">
			<a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
			<div class="dropdown-menu dropdown-menu-right">
				<ul class="link-list-opt no-bdr">
					<li>
						<a class="justify" href="{{ route('detail-label-print', ['id' => $id]) }}"><span><em class="icon ni ni-eye mr-2"></em>View Detail</span></a>
					</li>
				</ul>
			</div>
		</div>
	</li>
@else
	<li>
		<div class="drodown">
			<a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
			<div class="dropdown-menu dropdown-menu-right">
				<ul class="link-list-opt no-bdr">
					<li>
						<a class="justify" href="{{ route('detail-label-print', ['id' => $id]) }}"><span><em class="icon ni ni-eye mr-2"></em>View Detail</span></a>
					</li>
					<li>
						<a class="edit-data justify" data-bahan-baku="{{ $kode_bahan_baku }}" data-berat-estimasi="{{ $berat_estimasi }}" data-id="{{ $id }}" data-label-barcode="{{ $label_barcode }}" data-label="{{ $label }}" data-nama-bahan-baku="{{ $nama_bahan_baku }}" data-nama-supplier="{{ $nama_supplier }}" data-no-po="{{ $no_po }}" data-supplier="{{ $kode_supplier }}" data-target="#modal-edit" data-toggle="modal" style="cursor:pointer;">
							<span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
						</a>
					</li>
					<li>
						<a {{-- data-toggle="modal" data-target="#modalDelete" --}} class="delete-data justify" data-id="{{ $id }}" style="cursor: pointer;">
							<span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</li>
@endif
