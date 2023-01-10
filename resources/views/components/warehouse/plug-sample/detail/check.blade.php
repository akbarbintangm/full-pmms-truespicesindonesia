@if ($status == 0)
    <div class="custom-control custom-control-sm custom-checkbox">
        <input autocomplete="off" class="custom-control-input check-{{ $id_ultraviolet }} checker form-control" data-id="{{ $id_ultraviolet }}" id="check-{{ $id_ultraviolet }}" type="checkbox">
        <label class="custom-control-label" for="check-{{ $id_ultraviolet }}"></label>
    </div>
@endif
