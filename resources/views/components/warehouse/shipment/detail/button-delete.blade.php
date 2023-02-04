@if ($status != 0)
    <button class="btn btn-danger btn-lg btn-disabled" disabled><i class="ni ni-undo"></i></button>
@else
    <button class="reset-detail-shipment btn btn-danger btn-lg" data-id-pallet="{{ $id_pallet_production }}" data-id="{{ $id }}"><i class="ni ni-undo"></i></button>
@endif
