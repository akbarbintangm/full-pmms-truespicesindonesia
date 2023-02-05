@if ($status == 0)
    <span class="status-detail-sample badge badge-circle badge-danger">
        Racking
    </span>
@elseif($status == 1)
    <span class="status-detail-sample badge badge-circle badge-warning">
        OKKPD
    </span>
@elseif($status == 2)
    <span class="status-detail-sample badge badge-circle badge-success">
        Shipment
    </span>
@endif
