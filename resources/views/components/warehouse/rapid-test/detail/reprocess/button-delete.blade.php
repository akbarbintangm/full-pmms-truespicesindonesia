@if ($status != 0)
    <button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
@elseif($status == 0)
    @if ($status_sack == 1 || $status_sack == '' || $status_sack == 10)
        <button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
    @elseif ($status_sack == 99 || $status_sack == 0)
        <button class="reset-detail-rapid-test btn btn-danger btn-lg" data-id="{{ $id }}" data-action="reprocess"><i class="ni ni-undo"></i></button>
    @endif
@endif
