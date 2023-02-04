@if ($status == 0)
    <div class="custom-control custom-control-sm custom-checkbox">
        <input autocomplete="off" class="custom-control-input check-{{ $id_plug_sample_detail }} checker form-control" data-id="{{ $id_plug_sample_detail }}" id="check-{{ $id_plug_sample_detail }}" type="checkbox">
        <label class="custom-control-label" for="check-{{ $id_plug_sample_detail }}"></label>
    </div>
@endif
