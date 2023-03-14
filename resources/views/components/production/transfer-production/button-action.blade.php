@if (Auth::user()->role == 'AP')
	<li>
		<div class="drodown">
			<a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
			<div class="dropdown-menu dropdown-menu-right">
				<ul class="link-list-opt no-bdr">
					<li>
						<a class="justify" href="{{ route('detail-transfer-produksi', ['id' => $id, 'sid' => $id_label]) }}"><span><em class="icon ni ni-eye mr-2"></em>View Detail</span></a>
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
						<a class="justify" href="{{ route('detail-transfer-produksi', ['id' => $id, 'sid' => $id_label]) }}"><span><em class="icon ni ni-eye mr-2"></em>View Detail</span></a>
					</li>
					<li>
						<a class="edit-data justify" data-id="{{ $id }}" data-jumlah-permintaan="{{ $jumlah_permintaan }}" data-label="{{ $labels }}" data-shift="{{ $shift }}" data-tanggal-permintaan="{{ $tanggal_permintaan }}" data-target="#modal-edit" data-toggle="modal">
							<span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span></a>
					</li>
					<li>
						<a class="delete-data justify" data-id="{{ $id }}" data-target="#deleteModal" data-toggle="modal">
							<span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</li>
@endif
