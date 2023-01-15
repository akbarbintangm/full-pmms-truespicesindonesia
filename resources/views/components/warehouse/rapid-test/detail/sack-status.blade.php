@if ($status_sack == '')
    <span class="badge badge-dark">Draft</span>
@elseif ($status_sack == 0 || $status_sack == 99)
    <span class="badge badge-danger">Tidak Lolos</span>
@elseif ($status_sack == 1)
    <span class="badge badge-success">Lolos</span>
@endif
