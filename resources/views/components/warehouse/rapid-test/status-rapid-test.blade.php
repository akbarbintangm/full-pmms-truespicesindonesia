{{-- @if ($status_rapid_test == '' || $status_rapid_test == 10)
    <span class="badge badge-secondary">Draft</span>
@elseif($status_rapid_test == 1)
    <span class="badge badge-success">Lolos</span>
@elseif($status_rapid_test == 0)
    <span class="badge badge-danger">Tidak Lolos [Reproses]</span>
@endif --}}

<span class="badge badge-success">{{ $passed_rapid_test }} Lolos</span><br>
<span class="badge badge-secondary">{{ $draft_rapid_test }} Belum diproses</span><br>
<span class="badge badge-danger">{{ $not_passed_rapid_test }} Tidak Lolos</span><br>
