<div class="nk-notification-item dropdown-inner p-1">
    <div class="nk-notification-icon">
        <em class="icon icon-circle bg-{{ $alert_history }}-dim ni ni-{{ $action_history }}"></em>
    </div>
    <div class="nk-notification-content">
        <div class="nk-notification-text">
            {{ $content_history }}
            {{-- <span>Widthdrawl</span> --}}
        </div>
        <div class="nk-notification-time">
            {{-- {{ $created_at->diffForHumans() }} --}}
            {{ \Carbon\Carbon::parse($created_at)->diffForHumans() }}
        </div>
    </div>
</div>
