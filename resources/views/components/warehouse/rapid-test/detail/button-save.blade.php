@if ($status != 0)
    <button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
@elseif($status == 0)
    @if ($status_sack == 1)
        <button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
    @elseif ($status_sack == '' || $status_sack == 10)
        <button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
    @elseif ($status_sack == 0)
        <button class="save-detail-rapid-test btn btn-primary btn-lg" data-id="{{ $id }}"><i class="ni ni-check"></i></button>
    @elseif ($status_sack == 99)
        <button class="move-detail-rapid-test btn btn-secondary btn-lg" data-id="{{ $id }}"><i class="ni ni-arrow-from-right"></i></button>
    @endif
@endif
