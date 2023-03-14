@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	<li>
		<div class="drodown">
			<a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
			<div class="dropdown-menu dropdown-menu-right">
				<ul class="link-list-opt no-bdr">
					<li>
						<a class="justify" data-id="{{ $id }}" href="{{ route('detail-racking', ['id' => $id]) }}" style="cursor: pointer;">
							<span><em class="icon ni ni-eye-fill mr-2"></em>View
								Detail</span>
						</a>
					</li>
					<li>
						<a class="print-data justify" data-id="{{ $id }}" style="cursor: pointer;">
							<span><em class="icon ni ni-printer mr-2"></em>Export</span>
						</a>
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
						<a class="justify" data-id="{{ $id }}" href="{{ route('detail-racking', ['id' => $id]) }}" style="cursor: pointer;">
							<span><em class="icon ni ni-eye-fill mr-2"></em>View
								Detail</span>
						</a>
					</li>
					<li>
						<a class="edit-data justify" data-date="{{ $date_movement }}" data-id="{{ $id }}" data-pallet="{{ $pallet_code }}" data-rack="{{ $rack_code }}" data-target="#modal-edit" data-toggle="modal" style="cursor:pointer;">
							<span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
						</a>
					</li>
					<li>
						<a class="delete-data justify" data-id="{{ $id }}" style="cursor: pointer;">
							<span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
						</a>
					</li>
					<li>
						<a class="print-data justify" data-id="{{ $id }}" style="cursor: pointer;">
							<span><em class="icon ni ni-printer mr-2"></em>Export</span>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</li>
@endif
