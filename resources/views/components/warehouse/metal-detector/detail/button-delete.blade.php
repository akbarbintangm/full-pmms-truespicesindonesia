@if ($status != 0)
    <button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
@else
    @if ($status_sack != null || $status_sample != null)
        <button class="reset-detail-metal-detector btn btn-danger btn-lg" data-id="{{ $id }}"><i class="ni ni-undo"></i></button>
    @else
        <button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
    @endif
@endif
