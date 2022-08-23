{{-- <span class="badge badge-circle {{ $status == 0 ? "badge-danger"
    : "badge-success text-dark" }}">
    {{ $status == 0 ? "Belum" : "Pre-Cracking" }}
</span>
--}}

<span class="badge badge-circle {{ $status == 0 ? " badge-danger" : "badge-success text-dark" }}">
    {{ $status == 0 ? "Belum" : "Cracking" }}
</span>
