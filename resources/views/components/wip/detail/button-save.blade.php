@if ($sample != null || $total_sample != null)
    <button class="text-light btn btn-md btn-primary mb-3 text-right btn-block btn-disabled disabled" disabled><em class="icon ni ni-check"></em></button>
@else
    <button data-wip="{{ $id_work_in_progress }}" data-id="{{ $id }}" data-idx="{{ $number }}" id="detail-wip-save-button-{{ $id }}"
        class="text-light detail-wip-printed btn btn-md btn-primary mb-3 text-right btn-block"><em class="icon ni ni-check"></em></button>
@endif
