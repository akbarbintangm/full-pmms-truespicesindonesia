@extends('layouts.app')

@section('title-page')
    Bahan Baku
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('dashboard-menu-item')
@endsection
@section('dashboard-menu-content')
@endsection
@section('dashboard-menu')
@endsection
@section('dashboard-primary-menu-item')
@endsection

@section('label-menu-item')
@endsection
@section('label-menu-content')
@endsection
@section('label-menu')
@endsection
@section('label-baku-menu-item')
@endsection

@section('bahan-baku-menu-item')
    active current-page
@endsection
@section('bahan-baku-menu-content')
    menu-active
@endsection
@section('bahan-baku-menu')
    active
@endsection
@section('bahan-baku-data-menu-item')
    active current-page
@endsection
@section('bahan-baku-report-menu-item')
@endsection

@section('produksi-menu-item')
@endsection
@section('produksi-menu-content')
@endsection
@section('produksi-menu')
@endsection
@section('produksi-transfer-menu-item')
@endsection
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
@endsection
@section('produksi-harian-menu-item')
@endsection
@section('produksi-harian-data-menu-item')
@endsection
@section('produksi-harian-report-menu-item')
@endsection
@section('produksi-wip-menu-item')
@endsection

@section('users-menu-item')
@endsection
@section('user-menu-content')
@endsection
@section('user-menu')
@endsection
@section('user-karyawan-menu-item')
@endsection
@section('user-supplier-menu-item')
@endsection

@section('menu-akses-menu-item')
@endsection
@section('menu-akses-content')
@endsection
@section('menu-akses')
@endsection
@section('menu-akses-primary-menu-item')
@endsection

@section('meta-link')
@endsection

@section('content')
    {{-- sidebar @s --}}
    @include('layouts.sidebar')
    {{-- sidebar @e --}}
    {{-- main @s --}}
    <div class="nk-main">
        {{-- wrap @s --}}
        <div class="nk-wrap">
            {{-- main header @s --}}
            @include('layouts.header')
            {{-- main header @e --}}
            {{-- content @s --}}
            <div class="nk-content ">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">Data Bahan Baku</h3>
                                        <div class="nk-block-des text-soft">
                                            {{-- <p>Welcome to TruSpices</p> --}}
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1"
                                                data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#"
                                                                class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                            {{-- <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li><a href="#"><span>Last 30 Days</span></a></li>
                                                                    <li><a href="#"><span>Last 6 Months</span></a></li>
                                                                    <li><a href="#"><span>Last 1 Years</span></a></li>
                                                                </ul>
                                                            </div> --}}
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modalAdd"
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Tambah
                                                                Bahan Baku</span></button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <div class="drodown">
                                                            <a href="#"
                                                                class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown"><em
                                                                    class="icon ni ni-printer mr-2"></em>Export</a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li>
                                                                        <a href="#"
                                                                            class="justify"><span><em
                                                                                    class="icon ni ni-file-pdf mr-2 "></em>PDF</span></a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="#" class="justify">
                                                                            <span><em class="icon ni ni-view-panel-sq mr-2"></em>Excel</span>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
                            <div class="nk-block">
                                @error('email')
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Gagal!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Bahan Baku</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount">{{ $countTotalRawMaterial }}</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrders"></canvas>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>{{-- .card-inner --}}
                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <table class="datatable-init table">
                                                    <thead>
                                                        <tr>
                                                            <th>No. Bahan Baku</th>
                                                            <th>Kode Bahan Baku</th>
                                                            <th>Nama Bahan Baku</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($allRawMaterials as $allRawMaterials)
                                                        <tr>
                                                            <td>{{ $allRawMaterials->no_kode_bahan_baku }}</td>
                                                            <td>{{ $allRawMaterials->kode_bahan_baku }}</td>
                                                            <td>{{ $allRawMaterials->nama_bahan_baku }}</td>
                                                            <td>
                                                                {{ $allRawMaterials->created_by }} <br>
                                                                <em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span
                                                                    class="d-none d-md-inline">{{ date('l, d F Y - H:i:s', strtotime($allRawMaterials->created_at)) }} WIB</span>
                                                            </td>
                                                            <td>
                                                                <li>
                                                                    <div class="drodown">
                                                                        <a href="#"
                                                                            class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                            data-toggle="dropdown"><em
                                                                                class="icon ni ni-menu-alt-r"></em></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <ul class="link-list-opt no-bdr">
                                                                                <li>
                                                                                    <a data-toggle="modal" data-target="#modalEdit" class="edit-data justify" style="cursor:pointer;"
                                                                                    data-id="{{ $allRawMaterials->id }}"
                                                                                    data-kode-bahan-baku="{{ $allRawMaterials->kode_bahan_baku }}"
                                                                                    data-no-bahan-baku="{{ $allRawMaterials->no_kode_bahan_baku }}"
                                                                                    data-nama-bahan-baku="{{ $allRawMaterials->nama_bahan_baku }}"
                                                                                    >
                                                                                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a data-toggle="modal" data-target="#modalDelete" style="cursor: pointer;" class="delete-data justify" data-id="{{ $allRawMaterials->id }}">
                                                                                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                        {{-- <tr>
                                                            <td>X.CLFRD0002</td>
                                                            <td>{{ date('l, d F Y - g:i A') }}</td>
                                                            <td><a href="" class="btn btn-primary">Detail</a></td>
                                                        </tr>
                                                        <tr>
                                                            <td>X.CLFRD0003</td>
                                                            <td>{{ date('l, d F Y - g:i A') }}</td>
                                                            <td><a href="" class="btn btn-primary">Detail</a></td>
                                                        </tr> --}}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!-- .card-preview -->
                                        {{-- </div> --}}
                                        <!-- nk-block -->
                                    </div>

                                </div>{{-- .row --}}
                            </div>{{-- .nk-block --}}
                        </div>
                    </div>
                </div>
            </div>
            {{-- content @e --}}
            {{-- footer @s --}}
            @include('layouts.footer')

            {{-- footer @e --}}
        </div>
        {{-- wrap @s --}}
    </div>
    {{-- main @e --}}

    <div class="modal fade" tabindex="-1" id="modalAdd">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bahan Baku</h5>
                    <a class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form id="formAdd" action="{{ route('tambah-bahan-baku') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <div class="col-xl-6">
                                {{-- <div class="form-group"> --}}
                                <label class="form-label" for="default-06">No. Bahan Baku</label>
                                <div class="form-control-wrap ">
                                    <input type="number" name="no_kode_bahan_baku" class="form-control" required id="inPO" readonly
                                    @if (!$lastID)
                                        value="1"
                                    @else
                                        value="{{ $lastID->no_kode_bahan_baku+1 }}"
                                    @endif
                                    >
                                </div>
                                {{-- </div> --}}
                            </div>
                            <div class="col-xl-6">
                                {{-- <div class="form-group"> --}}
                                <label class="form-label" for="default-06">Kode Bahan Baku</label>
                                <div class="form-control-wrap ">
                                    <input name="kode_bahan_baku" style="text-transform: uppercase" type="text" class="form-control" required placeholder="Cth: CL">
                                </div>
                                {{-- </div> --}}
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-06">Nama Bahan Baku</label>
                            <div class="form-control-wrap ">
                                <input name="nama_bahan_baku" style="text-transform: capitalize" type="text" class="form-control" required placeholder="Cth: Cloves">
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" id="modalEdit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Bahan Baku</h5>
                    <a class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form id="formEdit" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <div class="col-xl-6">
                                {{-- <div class="form-group"> --}}
                                <label class="form-label" for="default-06">No. Bahan Baku</label>
                                <div class="form-control-wrap ">
                                    <input type="number" name="no_kode_bahan_baku" class="form-control" required id="no_bahan_baku_update" readonly>
                                </div>
                                {{-- </div> --}}
                            </div>
                            <div class="col-xl-6">
                                {{-- <div class="form-group"> --}}
                                <label class="form-label" for="default-06">Kode Bahan Baku</label>
                                <div class="form-control-wrap ">
                                    <input id="kode_bahan_baku_update" name="kode_bahan_baku" type="text" class="form-control" required placeholder="Cth: CL">
                                </div>
                                {{-- </div> --}}
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-06">Nama Bahan Baku</label>
                            <div class="form-control-wrap ">
                                <input id="nama_bahan_baku_update" name="nama_bahan_baku" type="text" class="form-control" required placeholder="Cth: Cloves">
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" id="modalDelete">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Bahan Baku</h5>
                    <a class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <label>Apakah Anda ingin menghapus data ini?</label>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="delete-button btn btn-lg btn-primary">Hapus</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    {{-- <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script> --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#bbSelect').change(function() {
                $('#valBB').html($(this).val());
            }).change();
            $('#supSelect').change(function() {
                $('#valSup').html($(this).val());
            }).change();
            $('#inPO').keyup(function() {
                // $('#valPO').html($('#inPO').val());
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.edit-data').on('click', function() {
                $('#formAdd').trigger("reset");
                $('#formEdit').trigger("reset");

                var id = $(this).data('id');
                var no_bahan_baku = $(this).data('no-bahan-baku');
                var nama_bahan_baku = $(this).data('nama-bahan-baku');
                var kode_bahan_baku = $(this).data('kode-bahan-baku');

                $('#no_bahan_baku_update').val(no_bahan_baku);
                $('#nama_bahan_baku_update').val(nama_bahan_baku);
                $('#kode_bahan_baku_update').val(kode_bahan_baku);

                var url = '{{ route('update-bahan-baku', ':id') }}';
                url = url.replace(':id', id);
                $('#formEdit').attr('action',url);
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.delete-data').on('click', function() {
                var id = $(this).data('id');
                var url = '{{ route('hapus-bahan-baku', ':id') }}';
                url = url.replace(':id', id);
                /* $('#formDelete').attr('action',url); */
                $('.delete-button').on('click', function() {
                    location.href = url;
                });
            });
        });
    </script>
@endsection
