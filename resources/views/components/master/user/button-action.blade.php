<li>
    <div class="drodown">
        <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
            class="icon ni ni-menu-alt-r"></em></a>
            <div class="dropdown-menu dropdown-menu-right">
                <ul class="link-list-opt no-bdr">
                    @if($email == 'administrator@gmail.com' && $email == 'developer@gmail.com')
                    <li>
                        <a style="cursor: pointer;" class="justify">
                            <span><em class="icon ni ni-server-fill mt-1 mr-2"></em>Tidak ada aksi!</span>
                        </a>
                    </li>
                    @elseif($email == Auth::user()->email)
                    <li>
                        <a style="cursor: pointer;" class="justify">
                            <span><em class="icon ni ni-server-fill mt-1 mr-2"></em>Tidak ada aksi untuk Anda!</span>
                        </a>
                    </li>
                    @else
                        @if($status == "Nonaktif")
                        <li>
                            <a class="justify confirm-user" data-id="{{ $id }}" style="cursor: pointer;">
                                <span><em class="icon ni ni-check mr-2"></em>Konfirmasi</span>
                            </a>
                        </li>
                        @elseif($status == "Aktif")
                        <li>
                            <a class="justify unconfirm-user" data-id="{{ $id }}" style="cursor: pointer;">
                                <span><em class="icon ni ni-user mr-2"></em>Batal Konfirmasi</span>
                            </a>
                        </li>
                        @else
                        <li>
                            <a class="justify unconfirm-user" data-id="{{ $id }}" style="cursor: pointer;">
                                <span><em class="icon ni ni-user mr-2"></em>Batal Konfirmasi</span>
                            </a>
                        </li>
                    @endif
                    <li>
                        <a data-toggle="modal" data-target="#modal-edit" class="justify edit-data" style="cursor:pointer;"
                        data-id="{{ $id }}"
                        data-name="{{ $name }}"
                        data-phone="{{ $phone }}"
                        data-staff-code="{{ $staff_code }}"
                        data-status-sdm="{{ $status_sdm }}"
                        data-status="{{ $status }}"
                        data-role="{{ $role }}"
                        data-email="{{ $email }}">
                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                    </a>
                </li>
                <li>
                    <a class="justify delete-data" {{-- data-toggle="modal" data-target="#modalDelete" --}} data-id="{{ $id }}" style="cursor: pointer;">
                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</li>
