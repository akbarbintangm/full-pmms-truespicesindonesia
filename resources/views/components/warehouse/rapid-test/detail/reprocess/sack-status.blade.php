@if ($status_sack == '' || $status_sack == 10)
    <span class="badge badge-dark">Draft</span>
@elseif ($status_sack == 0 || $status_sack == 99)
    @if ($reprocess <= 0)
        <span class="badge badge-dark">Draft</span>
    @else
        <span class="badge badge-danger">Tidak Lolos</span>
    @endif
@elseif ($status_sack == 1)
    <span class="badge badge-success">Lolos</span>
@endif
