<li>
    <div class="drodown">
        <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                <li>
                    <a data-toggle="modal" data-target="#modal-edit" class="edit-data justify" style="cursor:pointer;"
                        data-id="{{ $id }}"
                        data-kode-bahan-baku="{{ $kode_bahan_baku }}"
                        data-no-bahan-baku="{{ $no_kode_bahan_baku }}"
                        data-nama-bahan-baku="{{ $nama_bahan_baku }}">
                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                    </a>
                </li>
                <li>
                    <a class="delete-data justify" {{-- data-toggle="modal" data-target="#modalDelete" --}} style="cursor: pointer;" data-id="{{ $id }}">
                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</li>
