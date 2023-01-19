<div class="nk-sidebar" data-content="sidebarMenu">
    <div class="nk-sidebar-bar">
        <div class="nk-apps-brand">
            <a href="{{ route('dashboard') }}" class="logo-link">
                <img class="logo-light logo-img" src="{{ asset('lib/images/favicon.png') }}" srcset="{{ asset('lib/images/favicon.png') }} 2x" alt="logo">
                <img class="logo-dark logo-img" src="{{ asset('lib/images/favicon.png') }}" srcset="{{ asset('lib/images/favicon.png') }} 2x" alt="logo-dark">
            </a>
        </div>
        <div class="nk-sidebar-element">
            <div class="nk-sidebar-body">
                <div class="nk-sidebar-content" data-simplebar>
                    <div class="nk-sidebar-menu">
                        <ul class="nk-menu apps-menu">
                            <li class="nk-menu-item @yield('dashboard-menu-item')">
                                <a href="#" class="nk-menu-link nk-menu-switch" data-target="navDashboards" title="Main Dashboard">
                                    <span class="nk-menu-icon"><em class="icon ni ni-dashboard"></em></span>
                                </a>
                            </li>
                            <li class="nk-menu-item @yield('label-menu-item')">
                                <a href="#" class="nk-menu-link nk-menu-switch" data-target="navApps" title="Incoming">
                                    <span class="nk-menu-icon"><em class="icon ni ni-label"></em></span>
                                </a>
                            </li>
                            <li class="nk-menu-item @yield('produksi-menu-item')">
                                <a href="#" class="nk-menu-link nk-menu-switch" data-target="navMisc" title="Produksi">
                                    <span class="nk-menu-icon"><em class="icon ni ni-package"></em></span>
                                </a>
                            </li>
                            <li class="nk-menu-item @yield('wip-menu-item')">
                                <a href="#" class="nk-menu-link nk-menu-switch" data-target="navOther" title="Warehouse">
                                    <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill"></em></span>
                                </a>
                            </li>
                            <li class="nk-menu-hr"></li>
                            <li class="nk-menu-item @yield('master-data-menu-item')">
                                <a href="#" class="nk-menu-link nk-menu-switch " data-target="navPages" title="Master Data">
                                    <span class="nk-menu-icon"><em class="icon ni ni-cmd"></em></span>
                                </a>
                            </li>
                            <li class="nk-menu-item @yield('users-menu-item')">
                                <a href="#" class="nk-menu-link nk-menu-switch" data-target="navUser" title="User">
                                    <span class="nk-menu-icon"><em class="icon ni ni-user"></em></span>
                                </a>
                            </li>
                            {{-- <li class="nk-menu-item @yield('menu-akses-menu-item')">
                                <a href="#" class="nk-menu-link nk-menu-switch" data-target="navMenu" title="Menu Akses">
                                    <span class="nk-menu-icon"><em class="icon ni ni-layout-alt"></em></span>
                                </a>
                            </li> --}}
                            <li class="nk-menu-item @yield('docs-menu-item')">
                                <a href="#" class="nk-menu-link nk-menu-switch" data-target="navDocs" title="Documentation">
                                    <span class="nk-menu-icon"><em class="icon ni ni-file"></em></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="nk-sidebar-profile nk-sidebar-profile-fixed dropdown">
                    <a href="#" data-toggle="dropdown" data-offset="50,-50">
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
            <div class="nk-menu-content @yield('dashboard-menu-content')" data-content="navDashboards">
                <h5 class="title">Overview</h5>
                <ul class="nk-menu @yield('dashboard-menu')">
                    <li class="nk-menu-item @yield('dashboard-primary-menu-item')">
                        <a href="{{ route('dashboard') }}" class="nk-menu-link">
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
                        <a href="{{ route('label-print') }}" class="nk-menu-link">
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
                        <a href="{{ route('bahan-baku') }}" class="nk-menu-link ">
                            <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb-fill"></em></span>
                            <span class="nk-menu-text">Bahan Baku</span>
                        </a>
                    </li>
                    <li class="nk-menu-item has-sub @yield('berat-sak-data-menu-item')">
                        <a href="{{ route('berat-sak') }}" class="nk-menu-link ">
                            <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill-c"></em></span>
                            <span class="nk-menu-text">Berat Sak</span>
                        </a>
                    </li>
                    <li class="nk-menu-item has-sub @yield('pallet-data-menu-item')">
                        <a href="{{ route('pallet') }}" class="nk-menu-link ">
                            <span class="nk-menu-icon"><em class="icon ni ni-layer-fill"></em></span>
                            <span class="nk-menu-text">Storage</span>
                        </a>
                    </li>
                    <li class="nk-menu-item has-sub @yield('shift-data-menu-item')">
                        <a href="{{ route('shift') }}" class="nk-menu-link ">
                            <span class="nk-menu-icon"><em class="icon ni ni-clock"></em></span>
                            <span class="nk-menu-text">Shift</span>
                        </a>
                    </li>
                    <li class="nk-menu-item has-sub @yield('line-data-menu-item')">
                        <a href="{{ route('line') }}" class="nk-menu-link ">
                            <span class="nk-menu-icon"><em class="icon ni ni-panel"></em></span>
                            <span class="nk-menu-text">Line</span>
                        </a>
                    </li>
                    <li class="nk-menu-item @yield('user-supplier-menu-item')">
                        <a href="{{ route('supplier') }}" class="nk-menu-link">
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
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-tranx-fill"></em></span>
                            <span class="nk-menu-text">Transfer Produksi</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item @yield('produksi-trasfer-data-menu-item')">
                                <a href="{{ route('transfer-produksi') }}" class="nk-menu-link"><span class="nk-menu-text">Data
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
                                    <a href="{{ route('mesin-cracking', [request()->route()->parameters['id'], request()->route()->parameters['sid']]) }}" class="nk-menu-link"><span
                                            class="nk-menu-text">Cracking</span></a>
                                @else
                                    <a class="nk-menu-link"><span class="nk-menu-text">Cracking</span></a>
                                @endif
                            </li>
                        </ul>
                    </li>
                    <li class="nk-menu-item @yield('produksi-harian-menu-item')">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-repeat-fill"></em></span>
                            <span class="nk-menu-text">Harian Produksi</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item @yield('share-line-menu-item')">
                                <a href="{{ route('share-line') }}" class="nk-menu-link"><span class="nk-menu-text">Share Line</span></a>
                            </li>
                            <li class="nk-menu-item @yield('sortir-menu-item')">
                                @if (Route::currentRouteName() == 'sortir' ||
                                    Route::currentRouteName() == 'cutting' ||
                                    Route::currentRouteName() == 'reproses' ||
                                    Route::currentRouteName() == 'ultraviolet' ||
                                    Route::currentRouteName() == 'by-product')
                                    <a href="{{ route('sortir', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"
                                        class="nk-menu-link"><span class="nk-menu-text">Sortir</span></a>
                                @else
                                    <a class="nk-menu-link"><span class="nk-menu-text">Sortir</span></a>
                                @endif
                            </li>
                            <li class="nk-menu-item @yield('cutting-menu-item')">
                                @if (Route::currentRouteName() == 'sortir' ||
                                    Route::currentRouteName() == 'cutting' ||
                                    Route::currentRouteName() == 'reproses' ||
                                    Route::currentRouteName() == 'ultraviolet' ||
                                    Route::currentRouteName() == 'by-product')
                                    <a href="{{ route('cutting', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"
                                        class="nk-menu-link"><span class="nk-menu-text">Cutting</span></a>
                                @else
                                    <a class="nk-menu-link"><span class="nk-menu-text">Cutting</span></a>
                                @endif
                            </li>
                            <li class="nk-menu-item @yield('reproses-menu-item')">
                                @if (Route::currentRouteName() == 'sortir' ||
                                    Route::currentRouteName() == 'cutting' ||
                                    Route::currentRouteName() == 'reproses' ||
                                    Route::currentRouteName() == 'ultraviolet' ||
                                    Route::currentRouteName() == 'by-product')
                                    <a href="{{ route('reproses', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"
                                        class="nk-menu-link"><span class="nk-menu-text">Cracking Ulang</span></a>
                                @else
                                    <a class="nk-menu-link"><span class="nk-menu-text">Cracking Ulang</span></a>
                                @endif
                            </li>
                            <li class="nk-menu-item @yield('ultraviolet-menu-item')">
                                @if (Route::currentRouteName() == 'sortir' ||
                                    Route::currentRouteName() == 'cutting' ||
                                    Route::currentRouteName() == 'reproses' ||
                                    Route::currentRouteName() == 'ultraviolet' ||
                                    Route::currentRouteName() == 'by-product')
                                    <a href="{{ route('ultraviolet', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"
                                        class="nk-menu-link"><span class="nk-menu-text">Ultraviolet</span></a>
                                @else
                                    <a class="nk-menu-link"><span class="nk-menu-text">Ultraviolet</span></a>
                                @endif
                            </li>
                            <li class="nk-menu-item @yield('by-product-menu-item')">
                                @if (Route::currentRouteName() == 'sortir' ||
                                    Route::currentRouteName() == 'cutting' ||
                                    Route::currentRouteName() == 'reproses' ||
                                    Route::currentRouteName() == 'ultraviolet' ||
                                    Route::currentRouteName() == 'by-product')
                                    <a href="{{ route('by-product', [request()->route()->parameters['id'], request()->route()->parameters['idp'], request()->route()->parameters['idl']]) }}"
                                        class="nk-menu-link"><span class="nk-menu-text">By Product</span></a>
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
                    <li class="nk-menu-item @yield('wip-master-menu-item')">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill"></em></span>
                            <span class="nk-menu-text">WIP Produksi</span>
                        </a>
                        <ul class="nk-menu-sub">
                            {{-- <li class="nk-menu-item @yield('wip-data-menu-item')">
                                <a href="{{ route('wip-produksi') }}" class="nk-menu-link"><span class="nk-menu-text">Work In Progress</span></a>
                            </li> --}}
                            <li class="nk-menu-item @yield('wis-data-menu-item')">
                                <a href="{{ route('wip-spreadsheet') }}" class="nk-menu-link"><span class="nk-menu-text">Pallet Spreadsheet</span></a>
                            </li>
                        </ul>
                    </li>
                    <li class="nk-menu-item @yield('as-menu-item')">
                        <a href="{{ route('plug-sample') }}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-policy-fill"></em></span>
                            <span class="nk-menu-text">Sample QC</span>
                        </a>
                    </li>
                    <li class="nk-menu-item @yield('md-menu-item')">
                        <a href="{{ route('metal-detector') }}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-activity-round-fill"></em></span>
                            <span class="nk-menu-text">Metal Detector</span>
                        </a>
                    </li>
                    <li class="nk-menu-item @yield('rt-menu-item')">
                        <a href="{{ route('rapid-test') }}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-centos"></em></span>
                            <span class="nk-menu-text">Rapid Test</span>
                        </a>
                    </li>
                    <li class="nk-menu-item @yield('rk-menu-item')">
                        <a href="{{ route('racking') }}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-row-view"></em></span>
                            <span class="nk-menu-text">Racking</span>
                        </a>
                    </li>
                    <li class="nk-menu-item @yield('sp-menu-item')">
                        <a href="{{ route('shipment') }}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-row-view"></em></span>
                            <span class="nk-menu-text">Shipment</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="nk-menu-content @yield('user-menu-content')" data-content="navUser">
                <h5 class="title">User</h5>
                <ul class="nk-menu @yield('user-menu')">
                    <li class="nk-menu-item @yield('user-karyawan-menu-item')">
                        <a href="{{ route('user') }}" class="nk-menu-link">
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
            <div class="nk-menu-content @yield('docs-menu-content')" data-content="navDocs">
                <h5 class="title">Documentation</h5>
                <ul class="nk-menu @yield('docs-menu')">
                    <li class="nk-menu-item @yield('docs-menu-item')">
                        <a href="{{ route('docs') }}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-layout-alt-fill"></em></span>
                            <span class="nk-menu-text">Documentations</span></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
