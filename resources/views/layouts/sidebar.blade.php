<div class="nk-sidebar" data-content="sidebarMenu">
    <div class="nk-sidebar-bar">
        <div class="nk-apps-brand">
            <a class="logo-link" href="{{ route('dashboard') }}">
                <img alt="logo" class="logo-light logo-img" src="{{ asset('lib/images/favicon.png') }}" srcset="{{ asset('lib/images/favicon.png') }} 2x">
                <img alt="logo-dark" class="logo-dark logo-img" src="{{ asset('lib/images/favicon.png') }}" srcset="{{ asset('lib/images/favicon.png') }} 2x">
            </a>
        </div>
        <div class="nk-sidebar-element">
            <div class="nk-sidebar-body">
                <div class="nk-sidebar-content" data-simplebar>
                    <div class="nk-sidebar-menu">
                        <ul class="nk-menu apps-menu">
                            @if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'DU' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KQC' || Auth::user()->role == 'QC' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP')
                                <li class="nk-menu-item @yield('dashboard-menu-item')">
                                    <a class="nk-menu-link nk-menu-switch" data-target="navDashboards" href="#" title="Main Dashboard">
                                        <span class="nk-menu-icon"><em class="icon ni ni-dashboard"></em></span>
                                    </a>
                                </li>
                                <li class="nk-menu-item @yield('label-menu-item')">
                                    <a class="nk-menu-link nk-menu-switch" data-target="navApps" href="#" title="Incoming">
                                        <span class="nk-menu-icon"><em class="icon ni ni-label"></em></span>
                                    </a>
                                </li>
                                <li class="nk-menu-item @yield('produksi-menu-item')">
                                    <a class="nk-menu-link nk-menu-switch" data-target="navMisc" href="#" title="Produksi">
                                        <span class="nk-menu-icon"><em class="icon ni ni-package"></em></span>
                                    </a>
                                </li>
                                <li class="nk-menu-item @yield('wip-menu-item')">
                                    <a class="nk-menu-link nk-menu-switch" data-target="navOther" href="#" title="Warehouse">
                                        <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill"></em></span>
                                    </a>
                                </li>
                                <li class="nk-menu-hr"></li>
                                <li class="nk-menu-item @yield('master-data-menu-item')">
                                    <a class="nk-menu-link nk-menu-switch" data-target="navPages" href="#" title="Master Data">
                                        <span class="nk-menu-icon"><em class="icon ni ni-cmd"></em></span>
                                    </a>
                                </li>
                                @if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'DU' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD')
                                    <li class="nk-menu-item @yield('users-menu-item')">
                                        <a class="nk-menu-link nk-menu-switch" data-target="navUser" href="#" title="User">
                                            <span class="nk-menu-icon"><em class="icon ni ni-user"></em></span>
                                        </a>
                                    </li>
                                    {{-- <li class="nk-menu-item @yield('menu-akses-menu-item')">
                                        <a href="#" class="nk-menu-link nk-menu-switch" data-target="navMenu" title="Menu Akses">
                                            <span class="nk-menu-icon"><em class="icon ni ni-layout-alt"></em></span>
                                        </a>
                                    </li> --}}
                                @endif
                            @elseif (Auth::user()->role == 'AP')
                                <li class="nk-menu-item @yield('produksi-menu-item')">
                                    <a class="nk-menu-link nk-menu-switch" data-target="navMisc" href="#" title="Produksi">
                                        <span class="nk-menu-icon"><em class="icon ni ni-package"></em></span>
                                    </a>
                                </li>
                                <li class="nk-menu-item @yield('wip-menu-item')">
                                    <a class="nk-menu-link nk-menu-switch" data-target="navOther" href="#" title="Warehouse">
                                        <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill"></em></span>
                                    </a>
                                </li>
                            @endif
                            <li class="nk-menu-hr"></li>
                            <li class="nk-menu-item @yield('docs-menu-item')">
                                <a class="nk-menu-link nk-menu-switch" data-target="navDocs" href="#" title="Documentation">
                                    <span class="nk-menu-icon"><em class="icon ni ni-file"></em></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="nk-sidebar-profile nk-sidebar-profile-fixed dropdown">
                    <a data-offset="50,-50" data-toggle="dropdown" href="#">
                        <div class="user-avatar">
                            <span>
                                {{ $firstName[0] . '' . $lastName[0] }}
                            </span>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-md ml-4">
                        <div class="dropdown-inner user-card-wrap d-none d-md-block">
                            <div class="user-card">
                                <div class="user-avatar">
                                    <span>
                                        {{ $firstName[0] . '' . $lastName[0] }}
                                    </span>
                                </div>
                                <div class="user-info">
                                    <span class="lead-text">{{ Auth::user()->name }}</span>
                                    <span class="sub-text text-soft">{{ Auth::user()->email }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-inner">
                            <ul class="link-list">
                                <li><a href="{{ route('view-profile') }}"><em class="icon ni ni-user-alt"></em><span>View Profile</span></a></li>
                                <li><a href="{{ route('account-activity') }}"><em class="icon ni ni-activity-alt"></em><span>Account Activity</span></a></li>
                            </ul>
                        </div>
                        <div class="dropdown-inner">
                            <ul class="link-list">
                                <li><a onClick="window.location.href='{{ route('auth-logout') }}';" style="cursor: pointer;"><em class="icon ni ni-signout"></em><span>Sign
                                            out</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="nk-sidebar-main is-light">
        <div class="nk-sidebar-inner" data-simplebar>
            @if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'DU' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KQC' || Auth::user()->role == 'QC' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP')
                <div class="nk-menu-content @yield('dashboard-menu-content')" data-content="navDashboards">
                    <h5 class="title">Overview</h5>
                    <ul class="nk-menu @yield('dashboard-menu')">
                        <li class="nk-menu-item @yield('dashboard-primary-menu-item')">
                            <a class="nk-menu-link" href="{{ route('dashboard') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-dashboard-fill"></em></span>
                                <span class="nk-menu-text">Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="nk-menu-content @yield('label-menu-content')" data-content="navApps">
                    <h5 class="title">Incoming</h5>
                    <ul class="nk-menu @yield('label-menu')">
                        <li class="nk-menu-item @yield('label-baku-menu-item')">
                            <a class="nk-menu-link" href="{{ route('label-print') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-ripple"></em></span>
                                <span class="nk-menu-text">Incoming Bahan Baku</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="nk-menu-content @yield('master-data-menu-content')" data-content="navPages">
                    <h5 class="title">Master Data</h5>
                    <ul class="nk-menu @yield('master-data-menu')">
                        <li class="nk-menu-item has-sub @yield('bahan-baku-data-menu-item')">
                            <a class="nk-menu-link" href="{{ route('bahan-baku') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb-fill"></em></span>
                                <span class="nk-menu-text">Bahan Baku</span>
                            </a>
                        </li>
                        <li class="nk-menu-item has-sub @yield('berat-sak-data-menu-item')">
                            <a class="nk-menu-link" href="{{ route('berat-sak') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill-c"></em></span>
                                <span class="nk-menu-text">Berat Sak</span>
                            </a>
                        </li>
                        <li class="nk-menu-item has-sub @yield('pallet-data-menu-item')">
                            <a class="nk-menu-link" href="{{ route('pallet') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-layer-fill"></em></span>
                                <span class="nk-menu-text">Storage</span>
                            </a>
                        </li>
                        <li class="nk-menu-item has-sub @yield('shift-data-menu-item')">
                            <a class="nk-menu-link" href="{{ route('shift') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-clock"></em></span>
                                <span class="nk-menu-text">Shift</span>
                            </a>
                        </li>
                        <li class="nk-menu-item has-sub @yield('line-data-menu-item')">
                            <a class="nk-menu-link" href="{{ route('line') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-panel"></em></span>
                                <span class="nk-menu-text">Line</span>
                            </a>
                        </li>
                        <li class="nk-menu-item @yield('user-supplier-menu-item')">
                            <a class="nk-menu-link" href="{{ route('supplier') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-users-fill"></em></span>
                                <span class="nk-menu-text">Suplier</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="nk-menu-content @yield('produksi-menu-content')" data-content="navMisc">
                    <h5 class="title">Produksi</h5>
                    <ul class="nk-menu @yield('produksi-menu')">
                        <li class="nk-menu-item @yield('produksi-transfer-menu-item')">
                            <a class="nk-menu-link nk-menu-toggle" href="#">
                                <span class="nk-menu-icon"><em class="icon ni ni-tranx-fill"></em></span>
                                <span class="nk-menu-text">Transfer Produksi</span>
                            </a>
                            <ul class="nk-menu-sub">
                                <li class="nk-menu-item @yield('produksi-trasfer-data-menu-item')">
                                    <a class="nk-menu-link" href="{{ route('transfer-produksi') }}"><span class="nk-menu-text">Data
                                            Transfer Produksi</span></a>
                                </li>
                                {{-- <li class="nk-menu-item @yield('pre-cracking-data-menu-item')">
                                    @if (Route::currentRouteName() == 'detail-transfer-produksi' ||
                                        /* Route::currentRouteName() == 'pre-cracking' || */
                                        Route::currentRouteName() == 'mesin-cracking')
                                        <a href="{{ route('pre-cracking', [request()->route()->parameters['id'], request()->route()->parameters['sid']]) }}" class="nk-menu-link"><span
                                                class="nk-menu-text">Pre-Cracking</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Pre-Cracking</span></a>
                                    @endif
                                </li> --}}
                                <li class="nk-menu-item @yield('cracking-data-menu-item')">
                                    @if (Route::currentRouteName() == 'detail-transfer-produksi' ||
                                            /* Route::currentRouteName() == 'pre-cracking' || */
                                            Route::currentRouteName() == 'mesin-cracking')
                                        <a class="nk-menu-link" href="{{ route('mesin-cracking', [request()->route()->parameters['id'], request()->route()->parameters['sid']]) }}"><span class="nk-menu-text">Cracking</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Cracking</span></a>
                                    @endif
                                </li>
                            </ul>
                        </li>
                        <li class="nk-menu-item @yield('produksi-harian-menu-item')">
                            <a class="nk-menu-link nk-menu-toggle" href="#">
                                <span class="nk-menu-icon"><em class="icon ni ni-repeat-fill"></em></span>
                                <span class="nk-menu-text">Harian Produksi</span>
                            </a>
                            <ul class="nk-menu-sub">
                                <li class="nk-menu-item @yield('share-line-menu-item')">
                                    <a class="nk-menu-link" href="{{ route('share-line') }}"><span class="nk-menu-text">Share Line</span></a>
                                </li>
                                <li class="nk-menu-item @yield('sortir-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('sortir', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">Sortir</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Sortir</span></a>
                                    @endif
                                </li>
                                <li class="nk-menu-item @yield('cutting-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('cutting', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">Cutting</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Cutting</span></a>
                                    @endif
                                </li>
                                <li class="nk-menu-item @yield('reproses-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('reproses', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">Cracking Ulang</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Cracking Ulang</span></a>
                                    @endif
                                </li>
                                <li class="nk-menu-item @yield('ultraviolet-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('ultraviolet', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">Ultraviolet</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Ultraviolet</span></a>
                                    @endif
                                </li>
                                <li class="nk-menu-item @yield('by-product-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('by-product', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">By Product</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">By Product</span></a>
                                    @endif
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <div class="nk-menu-content @yield('wip-menu-content')" data-content="navOther">
                    <h5 class="title">Warehouse</h5>
                    <ul class="nk-menu @yield('wip-menu')">
                        {{-- <li class="nk-menu-item @yield('wip-master-menu-item')">
                            <a href="#" class="nk-menu-link nk-menu-toggle">
                                <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill"></em></span>
                                <span class="nk-menu-text">WIP Produksi</span>
                            </a>
                            <ul class="nk-menu-sub">
                                <li class="nk-menu-item @yield('wip-data-menu-item')">
                                    <a href="{{ route('wip-produksi') }}" class="nk-menu-link"><span class="nk-menu-text">Work In Progress</span></a>
                                </li>
                                <li class="nk-menu-item @yield('wis-data-menu-item')">
                                    <a href="{{ route('wip-spreadsheet') }}" class="nk-menu-link"><span class="nk-menu-text">Pallet Spreadsheet</span></a>
                                </li>
                            </ul>
                        </li> --}}
                        <li class="nk-menu-item @yield('as-menu-item')">
                            <a class="nk-menu-link" href="{{ route('plug-sample') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-policy-fill"></em></span>
                                <span class="nk-menu-text">Sample QC</span>
                            </a>
                        </li>
                        @if (Auth::user()->role != 'KQC' || Auth::user()->role != 'QC')
                            <li class="nk-menu-item @yield('md-menu-item')">
                                <a class="nk-menu-link" href="{{ route('metal-detector') }}">
                                    <span class="nk-menu-icon"><em class="icon ni ni-activity-round-fill"></em></span>
                                    <span class="nk-menu-text">Metal Detector</span>
                                </a>
                            </li>
                        @endif
                        <li class="nk-menu-item @yield('rt-menu-item')">
                            <a class="nk-menu-link" href="{{ route('rapid-test') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-centos"></em></span>
                                <span class="nk-menu-text">Rapid Test</span>
                            </a>
                        </li>
                        <li class="nk-menu-item @yield('rk-menu-item')">
                            <a class="nk-menu-link" href="{{ route('racking') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-row-view"></em></span>
                                <span class="nk-menu-text">Racking</span>
                            </a>
                        </li>
                        @if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'DU' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH'|| Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
                            <li class="nk-menu-item @yield('ap-menu-item')">
                                <a class="nk-menu-link" href="{{ route('authority-product') }}">
                                    <span class="nk-menu-icon"><em class="icon ni ni-link-group"></em></span>
                                    <span class="nk-menu-text">OKKPD</span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'DU' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH')
                            <li class="nk-menu-item @yield('sp-menu-item')">
                                <a class="nk-menu-link" href="{{ route('shipment') }}">
                                    <span class="nk-menu-icon"><em class="icon ni ni-truck"></em></span>
                                    <span class="nk-menu-text">Shipment</span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'DU' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH')
                            <li class="nk-menu-item @yield('tl-menu-item')">
                                <a class="nk-menu-link" href="{{ route('tracking') }}">
                                    <span class="nk-menu-icon"><em class="icon ni ni-search"></em></span>
                                    <span class="nk-menu-text">Tracking Label (Y)</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @elseif (Auth::user()->role == 'AP')
                <div class="nk-menu-content @yield('produksi-menu-content')" data-content="navMisc">
                    <h5 class="title">Produksi</h5>
                    <ul class="nk-menu @yield('produksi-menu')">
                        <li class="nk-menu-item @yield('produksi-transfer-menu-item')">
                            <a class="nk-menu-link nk-menu-toggle" href="#">
                                <span class="nk-menu-icon"><em class="icon ni ni-tranx-fill"></em></span>
                                <span class="nk-menu-text">Transfer Produksi</span>
                            </a>
                            <ul class="nk-menu-sub">
                                <li class="nk-menu-item @yield('produksi-trasfer-data-menu-item')">
                                    <a class="nk-menu-link" href="{{ route('transfer-produksi') }}"><span class="nk-menu-text">Data
                                            Transfer Produksi</span></a>
                                </li>
                                {{-- <li class="nk-menu-item @yield('pre-cracking-data-menu-item')">
                                    @if (Route::currentRouteName() == 'detail-transfer-produksi' ||
                                        /* Route::currentRouteName() == 'pre-cracking' || */
                                        Route::currentRouteName() == 'mesin-cracking')
                                        <a href="{{ route('pre-cracking', [request()->route()->parameters['id'], request()->route()->parameters['sid']]) }}" class="nk-menu-link"><span
                                                class="nk-menu-text">Pre-Cracking</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Pre-Cracking</span></a>
                                    @endif
                                </li> --}}
                                <li class="nk-menu-item @yield('cracking-data-menu-item')">
                                    @if (Route::currentRouteName() == 'detail-transfer-produksi' ||
                                            /* Route::currentRouteName() == 'pre-cracking' || */
                                            Route::currentRouteName() == 'mesin-cracking')
                                        <a class="nk-menu-link" href="{{ route('mesin-cracking', [request()->route()->parameters['id'], request()->route()->parameters['sid']]) }}"><span class="nk-menu-text">Cracking</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Cracking</span></a>
                                    @endif
                                </li>
                            </ul>
                        </li>
                        <li class="nk-menu-item @yield('produksi-harian-menu-item')">
                            <a class="nk-menu-link nk-menu-toggle" href="#">
                                <span class="nk-menu-icon"><em class="icon ni ni-repeat-fill"></em></span>
                                <span class="nk-menu-text">Harian Produksi</span>
                            </a>
                            <ul class="nk-menu-sub">
                                <li class="nk-menu-item @yield('share-line-menu-item')">
                                    <a class="nk-menu-link" href="{{ route('share-line') }}"><span class="nk-menu-text">Share Line</span></a>
                                </li>
                                <li class="nk-menu-item @yield('sortir-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('sortir', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">Sortir</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Sortir</span></a>
                                    @endif
                                </li>
                                <li class="nk-menu-item @yield('cutting-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('cutting', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">Cutting</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Cutting</span></a>
                                    @endif
                                </li>
                                <li class="nk-menu-item @yield('reproses-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('reproses', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">Cracking Ulang</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Cracking Ulang</span></a>
                                    @endif
                                </li>
                                <li class="nk-menu-item @yield('ultraviolet-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('ultraviolet', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">Ultraviolet</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">Ultraviolet</span></a>
                                    @endif
                                </li>
                                <li class="nk-menu-item @yield('by-product-menu-item')">
                                    @if (Route::currentRouteName() == 'sortir' || Route::currentRouteName() == 'cutting' || Route::currentRouteName() == 'reproses' || Route::currentRouteName() == 'ultraviolet' || Route::currentRouteName() == 'by-product')
                                        <a class="nk-menu-link" href="{{ route('by-product', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"><span class="nk-menu-text">By Product</span></a>
                                    @else
                                        <a class="nk-menu-link"><span class="nk-menu-text">By Product</span></a>
                                    @endif
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <div class="nk-menu-content @yield('wip-menu-content')" data-content="navOther">
                    <h5 class="title">Warehouse</h5>
                    <ul class="nk-menu @yield('wip-menu')">
                        {{-- <li class="nk-menu-item @yield('wip-master-menu-item')">
                            <a href="#" class="nk-menu-link nk-menu-toggle">
                                <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill"></em></span>
                                <span class="nk-menu-text">WIP Produksi</span>
                            </a>
                            <ul class="nk-menu-sub">
                                <li class="nk-menu-item @yield('wip-data-menu-item')">
                                    <a href="{{ route('wip-produksi') }}" class="nk-menu-link"><span class="nk-menu-text">Work In Progress</span></a>
                                </li>
                                <li class="nk-menu-item @yield('wis-data-menu-item')">
                                    <a href="{{ route('wip-spreadsheet') }}" class="nk-menu-link"><span class="nk-menu-text">Pallet Spreadsheet</span></a>
                                </li>
                            </ul>
                        </li> --}}
                        <li class="nk-menu-item @yield('as-menu-item')">
                            <a class="nk-menu-link" href="{{ route('plug-sample') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-policy-fill"></em></span>
                                <span class="nk-menu-text">Sample QC</span>
                            </a>
                        </li>
                        @if (Auth::user()->role != 'KQC' || Auth::user()->role != 'QC')
                            <li class="nk-menu-item @yield('md-menu-item')">
                                <a class="nk-menu-link" href="{{ route('metal-detector') }}">
                                    <span class="nk-menu-icon"><em class="icon ni ni-activity-round-fill"></em></span>
                                    <span class="nk-menu-text">Metal Detector</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif
            @if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'DU' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD')
                <div class="nk-menu-content @yield('user-menu-content')" data-content="navUser">
                    <h5 class="title">User</h5>
                    <ul class="nk-menu @yield('user-menu')">
                        <li class="nk-menu-item @yield('user-karyawan-menu-item')">
                            <a class="nk-menu-link" href="{{ route('user') }}">
                                <span class="nk-menu-icon"><em class="icon ni ni-user-fill"></em></span>
                                <span class="nk-menu-text">Karyawan</span></a>
                        </li>
                    </ul>
                </div>
                {{-- <div class="nk-menu-content @yield('menu-akses-content')" data-content="navMenu">
                    <h5 class="title">Menu Akses</h5>
                    <ul class="nk-menu @yield('menu-akses')">
                        <li class="nk-menu-item @yield('menu-akses-primary-menu-item')">
                            <a href="{{ route('menu-access') }}" class="nk-menu-link">
                                <span class="nk-menu-icon"><em class="icon ni ni-layout-alt-fill"></em></span>
                                <span class="nk-menu-text">Menu Akses</span></a>
                        </li>
                    </ul>
                </div> --}}
            @endif
            <div class="nk-menu-content @yield('docs-menu-content')" data-content="navDocs">
                <h5 class="title">Documentation</h5>
                <ul class="nk-menu @yield('docs-menu')">
                    <li class="nk-menu-item @yield('docs-menu-item')">
                        <a class="nk-menu-link" href="{{ route('docs') }}">
                            <span class="nk-menu-icon"><em class="icon ni ni-layout-alt-fill"></em></span>
                            <span class="nk-menu-text">Documentations</span></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
