<li>
    <div class="drodown">
        <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                <li>
                    <a class="edit-data justify" data-id-label="{{ $id_label }}" data-id-production="{{ $id_production }}" data-id-shift="{{ $id_shift }}" data-id-supervisor="{{ $id_supervisor }}" data-id="{{ $id }}" data-label="{{ $label }}" data-line="{{ $line }}" data-shift="{{ $shift }}" data-target="#modal-edit" data-toggle="modal" data-user-leader="{{ $user_leader }}" data-user-line="@foreach ($user_line as $user_line){{ $user_line->name }}, @endforeach" data-user-supervisor="{{ $user_supervisor }}" style="cursor:pointer;">
                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                    </a>
                </li>
                <li>
                    <a class="delete-data justify" data-id="{{ $id }}" style="cursor: pointer;">
                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                    </a>
                </li>
                <li>
                    <a class="btn-summary-print-line justify" data-id-label="{{ $id_label }}" data-id-production="{{ $id_production }}" data-id-shift="{{ $id_shift }}" data-id-supervisor="{{ $id_supervisor }}" data-id="{{ $id }}" data-label="{{ $label }}" data-line="{{ $line }}" data-shift="{{ $shift }}" style="cursor:pointer;">
                        <span><em class="icon ni ni-printer mr-2"></em>Export Gabungan</span>
                    </a>
                </li>
                {{-- <li>
                    <a class="print-data justify" data-id="{{ $id }}" style="cursor:pointer;">
                        <span><em class="icon ni ni-printer mr-2"></em>Export Gabungan</span>
                    </a>
                </li> --}}
            </ul>
        </div>
    </div>
</li>
