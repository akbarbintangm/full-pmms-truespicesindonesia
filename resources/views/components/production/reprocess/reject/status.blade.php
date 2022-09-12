<span class="badge badge-circle {{ $status == 0 ? 'badge-danger' : 'badge-success text-dark' }}">
    @if ($status == 0)
        Sortir
    @elseif($status == 1)
        Cutting
    @elseif($status == 2)
        Reprocess
    @elseif($status == 3)
        UV
    @endif
</span>

@if ($transfer_finish_sorting == 1)
    <span class="badge badge-circle {{ $transfer_finish_sorting == 0 ? 'badge-danger' : 'badge-dark text-light' }}">Sortir Finish</span>
@endif
@if ($transfer_reject_sorting == 1)
    <span class="badge badge-circle {{ $transfer_reject_sorting == 0 ? 'badge-danger' : 'badge-dark text-light' }}">Sortir Reject</span>
@endif
