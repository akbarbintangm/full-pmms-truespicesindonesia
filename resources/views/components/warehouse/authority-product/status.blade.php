@if ($status == null)
    <span class="badge badge-dark badge-sm">Draft</span>
@elseif ($status == 1)
    <span class="badge badge-success badge-sm">Lolos</span>
@else
    <span class="badge badge-danger badge-sm">Tidak Lolos</span>
@endif
