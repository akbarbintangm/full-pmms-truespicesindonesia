@if ($sample != null || $total_sample != null)
    <button data-wip="{{ $id_work_in_progress }}" data-id="{{ $id }}" data-idx="{{ $number }}" class="reset-detail-wip-row btn-block btn btn-md btn-danger">
        <em class="icon ni ni-undo"></em>
    </button>
@else
    <button class="btn-block btn btn-md btn-danger disabled btn-disabled" disabled>
        <em class="icon ni ni-undo"></em>
    </button>
@endif
