<li>
    <div class="drodown">
        <a href="#"
            class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
            data-toggle="dropdown"><em
                class="icon ni ni-menu-alt-r"></em></a>
        <div
            class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                <li>
                    <a href="{{ route('detail-plug-sample', ['id' => $id ]) }}"
                        class="justify"
                        style="cursor: pointer;"
                        data-id="{{ $id }}">
                        <span><em
                                class="icon ni ni-eye-fill mr-2"></em>View
                            Detail</span>
                    </a>
                </li>
                <li>
                    <a class="edit-data justify"
                        data-toggle="modal"
                        data-target="#modal-edit"
                        style="cursor:pointer;"
                        data-id="{{ $id }}"
                        data-shift="{{ $shift }}"
                        data-date-sample="{{ $date_sample }}">
                        <span><em
                                class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                    </a>
                </li>
                <li>
                    <a class="delete-data justify"
                        style="cursor: pointer;"
                        data-id="{{ $id }}">
                        <span><em
                                class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</li>
