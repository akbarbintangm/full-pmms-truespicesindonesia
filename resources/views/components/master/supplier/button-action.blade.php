<li>
    <div class="drodown">
        <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                <li>
                    <a data-toggle="modal" data-target="#modal-edit" class="edit-data justify" style="cursor:pointer;"
                        data-id="{{ $id }}" data-no-kode-supplier="{{ $no_kode_supplier }}"
                        data-kode-supplier="{{ $kode_supplier }}"
                        data-nama-supplier="{{ $nama_supplier }}">
                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                    </a>
                </li>
                <li>
                    <a {{-- data-toggle="modal" data-target="#modalDelete" --}} class="delete-data justify"
                        style="cursor:pointer;" data-id="{{ $id }}">
                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</li>
