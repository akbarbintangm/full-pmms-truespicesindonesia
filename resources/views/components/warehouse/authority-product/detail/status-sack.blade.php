@if ($status == null)
    <span class="badge badge-circle badge-danger text-light">Draft</span>
@elseif($status == 1)
    <span class="badge badge-circle badge-success text-light">Lolos</span>
@else
    <span class="badge badge-circle badge-danger text-light">Tidak Lolos</span>
@endif
