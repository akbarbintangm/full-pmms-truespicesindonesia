@if ($status != 0)
    <button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
@else
    @if ($hasil_sampel != null || $hasil_sampel != 0 || $sampel != null || $sampel != 0)
        <button class="reset-detail-sample btn btn-danger btn-lg" data-id="{{ $id }}"><i class="ni ni-undo"></i></button>
    @else
        <button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
    @endif
@endif
