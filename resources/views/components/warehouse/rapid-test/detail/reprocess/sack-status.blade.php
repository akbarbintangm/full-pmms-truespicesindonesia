@if ($status_sack == '' || $status_sack == 10)
    <span class="badge badge-dark">Draft</span>
@elseif ($status_sack == 0)
    @if ($reprocess <= 0)
        <span class="badge badge-dark">Draft</span>
    @else
        <span class="badge badge-danger">Tidak Lolos</span>
    @endif
@elseif ($status_sack == 1)
    <span class="badge badge-success">Lolos</span>
@elseif ($status_sack == 99 || $status_sack == 98)
    <span class="badge badge-success">Lolos (Sisa Hasil)</span>
@elseif ($status_sack == 97 || $status_sack == 96)
<span class="badge badge-success">Menjadi Jamur</span>
@endif
