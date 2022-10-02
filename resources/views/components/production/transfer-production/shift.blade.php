@if ($shift == 'Shift 1')
    <span class="badge badge-md bg-info text-white border-white round-lg">
        {{ $shift }}
    </span>
@elseif ($shift == 'Shift 2')
    <span class="badge badge-md bg-warning text-white border-white round-lg">
        {{ $shift }}
    </span>
@else
    <span class="badge badge-md bg-secondary text-white border-white round-lg">
        {{ $shift }}
    </span>
@endif
