@if (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP')
	<li>
		<div class="drodown">
			<a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
			<div class="dropdown-menu dropdown-menu-right">
				<ul class="link-list-opt no-bdr">
					<li>
						<a class="justify" data-id="{{ $id }}" href="{{ route('detail-rapid-test', ['id' => $id]) }}" style="cursor: pointer;"><span><em class="icon ni ni-eye-fill mr-2"></em> View Detail</span></a>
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
						<a class="justify" data-id="{{ $id }}" href="{{ route('detail-rapid-test', ['id' => $id]) }}" style="cursor: pointer;"><span><em class="icon ni ni-eye-fill mr-2"></em> View Detail</span></a>
					</li>
					<li>
						<a class="edit-data justify" data-date="{{ $date_rapid_test }}" data-id="{{ $id }}" data-pallet="{{ $pallet_code }}" data-shift="{{ $shift }}" data-target="#modal-edit" data-toggle="modal" style="cursor:pointer;"><span><em class="icon ni ni-pen-alt-fill mr-2"></em> Edit</span>
						</a>
					</li>
					<li>
						<a class="delete-data justify" data-id="{{ $id }}" style="cursor: pointer;">
							<span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</li>
@endif
