<li>
    <div class="drodown">
        <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                <li>
                    <a class="justify" data-id="{{ $id }}" href="{{ route('detail-metal-detector', ['id' => $id]) }}" style="cursor: pointer;">
                        <span><em class="icon ni ni-eye-fill mr-2"></em>View
                            Detail</span>
                    </a>
                </li>
                <li>
                    <a class="edit-data justify" data-date="{{ date('d-m-Y', strtotime($date)) }}" data-id="{{ $id }}" data-pallet="{{ $pallet_code }}" data-shift="{{ $shift }}" data-supervisor="{{ $supervisor }}" data-target="#modal-edit" data-toggle="modal" style="cursor:pointer;">
                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                    </a>
                </li>
                <li>
                    <a class="delete-data justify" data-id="{{ $id }}" style="cursor: pointer;">
                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
                @php
                    $totalKarung = DB::table('metal_detector_details')
                        ->select('metal_detector_details.*')
                        ->where('metal_detector_details.id_metal_detector', $id)
                        ->count();
                @endphp
                @if ($totalKarung != 0)
                    <li>
                        <a class="print-data justify" data-id="{{ $id }}" style="cursor: pointer;">
                            <span><em class="icon ni ni-printer mr-2"></em>Export</span>
                        </a>
                    </li>
                @else
                    <li>
                        <a class="justify">
                            <span><em class="icon ni ni-alert mr-2"></em>Tidak Ada Karung.</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</li>
