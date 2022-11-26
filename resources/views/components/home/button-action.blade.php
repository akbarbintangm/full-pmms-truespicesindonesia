{{-- <li>
    <div class="drodown">
        <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                <li>
                    <a href="{{ route('detail-label-print', ['id' => $id]) }}" class="justify"><span><em
                                class="icon ni ni-eye mr-2"></em>View Detail</span></a>
                </li>
                <li>
                    <a class="edit-data justify" data-toggle="modal" data-target="#modal-edit" style="cursor:pointer;"
                        data-id="{{ $id }}" data-label="{{ $label }}"
                        data-label-barcode="{{ $label_barcode }}"
                        data-berat-estimasi="{{ $berat_estimasi }}" data-no-po="{{ $no_po }}"
                        data-bahan-baku="{{ $kode_bahan_baku }}"
                        data-supplier="{{ $kode_supplier }}"
                        data-nama-bahan-baku="{{ $nama_bahan_baku }}"
                        data-nama-supplier="{{ $nama_supplier }}">
                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                    </a>
                </li>
                <li>
                    <a class="delete-data justify" style="cursor: pointer;" data-id="{{ $id }}">
                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</li> --}}
<a href="{{ route('sortir', ['id_share_line' => $id, 'id_production' => $id_production, 'id_label' => $id_label]) }}" class="btn btn-primary">Detail</a>
