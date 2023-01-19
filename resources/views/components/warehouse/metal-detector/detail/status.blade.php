{{-- <span class="status-detail-sample badge badge-circle {{ $status == 0 ? 'badge-danger' : 'badge-success text-dark' }}">
    {{ $status == 0 ? 'Metal Detector' : 'Rapid Test' }}
</span> --}}

@if ($status == 0)
    <span class="status-detail-sample badge badge-circle badge-danger">Metal Detector</span>
@elseif ($status == 1)
    <span class="status-detail-sample badge badge-circle badge-success">Rapid Test</span>
@elseif ($status == 2)
    <span class="status-detail-sample badge badge-circle badge-success">Racking</span>
@endif
