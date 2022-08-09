<div class="card card-bordered">
    <ul class="link-list-opt">
        @php
        $explodedListMenu = explode(',',$list_menu);
        @endphp
        @foreach ($explodedListMenu as $explodedListMenus)
        <li><a>
                @if ($explodedListMenus == 'Kedatangan Bahan Baku')
                <em class="icon ni ni-setting"></em>
                @elseif ($explodedListMenus == 'Transfer Produksi')
                <em class="icon ni ni-notify"></em>
                @elseif ($explodedListMenus == 'Cracking')
                <em class="icon ni ni-activity-alt"></em>
                @endif
                <span>{{ $explodedListMenus }}</span>
            </a></li>
        @endforeach
    </ul>
</div>
