<span class="badge badge-circle {{ $status == 0 ? 'badge-danger' : 'badge-success text-dark' }}">
    @if ($status == 0)
        Sortir
    @elseif($status == 1)
        Cutting
    @elseif($status == 2)
        Reprocess
    @elseif($status == 3)
        UV
    @elseif($status == 9)
        UV (Print)
    @endif
</span>
