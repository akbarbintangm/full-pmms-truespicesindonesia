@if ($status != 0)
    <button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
@else
    @if ($hasil_sampel != null || $hasil_sampel != 0 || $sampel != null || $sampel != 0)
        <button class="btn btn-primary btn-lg btn-disabled" disabled><i class="ni ni-check"></i></button>
    @else
        <button class="save-detail-sample btn btn-primary btn-lg" data-id="{{ $id }}"><i class="ni ni-check"></i></button>
    @endif
@endif
