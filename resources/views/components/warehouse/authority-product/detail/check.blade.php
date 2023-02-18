@if ($status == 0 || $status_move == 0 || $status_sack == 0 || $status_sack == null)
    <div class="custom-control custom-control-sm custom-checkbox">
        <input autocomplete="off" class="custom-control-input check-{{ $id_pallet_production }} checker form-control" data-id="{{ $id_pallet_production }}" data-rack="{{ $id_racking }}" id="check-{{ $id_pallet_production }}" type="checkbox">
        <label class="custom-control-label" for="check-{{ $id_pallet_production }}"></label>
    </div>
@endif
