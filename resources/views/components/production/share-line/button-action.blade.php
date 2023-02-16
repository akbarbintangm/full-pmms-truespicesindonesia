<li>
    <div class="drodown">
        <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                <li>
                    <a class="edit-data justify" data-toggle="modal" data-target="#modal-edit" style="cursor:pointer;" data-id="{{ $id }}" data-id-production="{{ $id_production }}" data-label="{{ $label }}" data-shift="{{ $shift }}" data-line="{{ $line }}" data-user-line="@foreach ($user_line as $user_line){{ $user_line->name }}, @endforeach" data-user-leader="{{ $user_leader }}" data-user-supervisor="{{ $user_supervisor }}">
                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                    </a>
                </li>
                <li>
                    <a class="delete-data justify" style="cursor: pointer;" data-id="{{ $id }}">
                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
                <li>
                    <a class="print-data justify" style="cursor: pointer;" style="cursor:pointer;" data-id="{{ $id }}" data-id-production="{{ $id_production }}" data-label="{{ $label }}" data-shift="{{ $shift }}" data-line="{{ $line }}" data-user-line="@foreach ($user_line as $user_line){{ $user_line->name }}, @endforeach" data-user-leader="{{ $user_leader }}" data-user-supervisor="{{ $user_supervisor }}"">
                        <span><em class="icon ni ni-printer mr-2"></em>Export Gabungan</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</li>
