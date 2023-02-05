@if ($status_sack == '')
    <span class="badge badge-circle badge-dark text-light">Draft</span>
@elseif($status_sack == 1)
    <span class="badge badge-circle badge-success text-light">Lolos</span>
@else
    <span class="badge badge-circle badge-danger text-light">Tidak Lolos</span>
@endif
