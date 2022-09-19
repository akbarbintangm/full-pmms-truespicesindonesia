@if ($shift == 1)
<span class="badge badge-md bg-info text-white border-white round-lg">
    Shift 1
</span>
@elseif ($shift == 2)
<span class="badge badge-md bg-warning text-white border-white round-lg">
    Shift 2
</span>
@else
<span class="badge badge-md bg-secondary text-white border-white round-lg">
    Shift 3
</span>
@endif
