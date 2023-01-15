@if ($status != 0)
    <button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
@else
    @if ($status_sack != '')
        <button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
    @else
        <button class="save-detail-rapid-test btn btn-primary btn-lg" data-id="{{ $id }}"><i class="ni ni-check"></i></button>
    @endif
@endif
