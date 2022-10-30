<span class="badge badge-circle {{ $status == 0 ? 'badge-danger' : 'badge-success text-dark' }}">
    @if ($status == 0)
        Sortir
    @elseif($status == 1 || $status == 5 || $status == 6)
        Cutting
    @elseif($status == 2)
        Reprocess
    @elseif($status == 3)
        UV
    @elseif($status == 4 || $status == 99)
        Tracing
    @endif
</span>
