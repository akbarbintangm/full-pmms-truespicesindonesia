@if ($status_rapid_test == '' || $status_rapid_test == 10)
    <span class="badge badge-secondary">Draft</span>
@elseif($status_rapid_test == 1)
    <span class="badge badge-success">Lolos</span>
@elseif($status_rapid_test == 0)
    <span class="badge badge-danger">Tidak Lolos [Reproses]</span>
@endif
