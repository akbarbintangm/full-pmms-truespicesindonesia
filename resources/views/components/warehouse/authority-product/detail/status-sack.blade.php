@if ($id_rapid_test_detail == null)
<span class="badge badge-danger">Tanpa Rapid Test</span>
@endif
@if ($status_sack == '' || $status_sack == 10)
    <span class="badge badge-dark">Belum diproses</span>
@elseif ($status_sack == 0 || $status_sack == 99)
    <span class="badge badge-danger">Tidak Lolos</span>
@elseif ($status_sack == 1)
    <span class="badge badge-success">Lolos</span>
@endif
<br>
@if ($reprocess >= 0)
    <span class="badge badge-dark">R ({{ $reprocess }})</span>
@endif
