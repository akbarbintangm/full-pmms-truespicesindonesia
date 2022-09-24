<li>
    <div class="drodown">
        <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                @if ($status_contains == 1 || $status_contains >= 1)
                    <li>
                        <a class="edit-data justify" data-toggle="modal" data-target="#modal-edit" style="cursor:pointer;" data-id="{{ $id }}" data-pallet-code="{{ $pallet_code }}"
                            data-status-contains="{{ $status_contains }}" data-total-sack="{{ $total_karung }}" data-max-contains="{{ $max_contains }}" data-product="{{ $produk_bahan_baku }}"
                            data-label="{{ $label_ultraviolet }}" data-id-label="{{ $id_ultraviolet }}">
                            <span><em class="icon ni ni-plus mr-2"></em>Tambah Karung</span>
                        </a>
                    </li>
                @endif
                <li>
                    <a class="delete-data justify" style="cursor: pointer;" data-id="{{ $id }}">
                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</li>
