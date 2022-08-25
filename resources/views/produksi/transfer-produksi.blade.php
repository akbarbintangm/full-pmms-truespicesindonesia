<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/css/select2.min.css">
@extends('layouts.app')

@section('title-page')
    Transfer Produksi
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
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
@endsection

@section('produksi-menu-item')
    active current-page
@endsection
@section('produksi-menu-content')
    menu-active
@endsection
@section('produksi-menu')
    active
@endsection
@section('produksi-transfer-menu-item')
    active current-page
@endsection
@section('produksi-trasfer-data-menu-item')
    has-sub active current-page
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
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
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
                                        <h3 class="nk-block-title page-title">Transfer Produksi</h3>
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
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span
                                                                    class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Buat Form</span>
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="modal" data-target="#print"
                                                                data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
                                                                </em>Export</a>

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
                                                            <h6 class="title">Total Transfer Produksi</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-transfer-produksi">{{ $countTotalProductions }}</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrder"></canvas>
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
                                            <div class="card-inner table-responsive-xl">
                                                <table class="{{-- datatable-init --}} table w-100 text-left">
                                                    <thead>
                                                        <tr>
                                                            <th>Tgl. Permintaan</th>
                                                            <th>Label</th>
                                                            <th>Shift</th>
                                                            <th>Jml. Permintaan Karung</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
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

    <div class="modal fade" tabindex="-1" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Transfer Request</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- <form id="formAdd" action="{{ route('tambah-transfer-produksi') }}" method="POST" enctype="multipart/form-data" class="form-validate is-alter">
                        @csrf --}}
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label class="form-label">Tgl. Permintaan</label>
                                    <div class="form-control-wrap">
                                        <div class="form-icon form-icon-left">
                                            <em class="icon ni ni-calendar"></em>
                                        </div>
                                        <input name="tanggal_permintaan" type="text" class="tanggal_permintaan form-control date-picker" id="datepicker"
                                            data-date-format="dd-mm-yyyy" value="{{ date('Y-m-d') }}" readonly onclick="this.val({{ date('Y-m-d') }})">
                                    </div>
                                </div>

                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Label</label>
                                    <div class="form-control-wrap">
                                        <select name="label" id="label" class="form-control form-control-lg" data-search="on">
                                            <option value="default_option" disabled selected>- Cari Label -</option>
                                            @if (empty($listLabels1))
                                                {{-- Empty State --}}
                                            @else
                                                @foreach ($listLabels1 as $listLabels1)
                                                    <option value="{{ $listLabels1->id }}">{{ $listLabels1->label }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="form-group mt-2">
                            <label class="form-label" for="email-address">Shift</label>
                            <div class="form-control-wrap">
                                <select name="shift" id="shift" class="form-select form-control form-control-lg" data-search="on">
                                    <option value="default_option" disabled selected>- Pilih Shift -</option>
                                    <option value="1">Shift 1 (08.00 - 16.00 WIB)</option>
                                    <option value="2">Shift 2 (15.00 - 20.00 WIB)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jumlah Permintaan Karung</label>
                            <div class="form-control-wrap">
                                <input name="jumlah_permintaan" id="jumlah_permintaan" type="text" class="form-control" placeholder="Cth: 21">
                            </div>
                        </div>
                        <div class="form-group text-right">
                            <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                            <button type="submit" class="button-save-transfer btn btn-lg btn-primary">Kirim</button>
                        </div>
                    {{-- </form> --}}
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="modal-edit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Transfer Request</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <label class="form-label">Data Lama</label>
                            <div class="dropdown-divier"></div>
                            <div class="form-group">
                                <label class="form-label">Tgl. Permintaan</label>
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-left">
                                        <em class="icon ni ni-calendar"></em>
                                    </div>
                                    <input disabled id="tanggal_permintaan_disabled" name="tanggal_permintaan" type="text" class="tanggal_permintaan_disabled form-control date-picker"
                                        id="datepicker2" data-date-format="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email-address">Label</label>
                                <div class="form-control-wrap">
                                    <input disabled id="label_disabled" name="label" class="label_disabled form-control">
                                </div>
                            </div>
                            <div class="form-group mt-2">
                                <label class="form-label" for="email-address">Shift</label>
                                <div class="form-control-wrap">
                                    <input disabled id="shift_disabled" name="shift" class="shift_disabled form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jumlah Permintaan Karung</label>
                                <div class="form-control-wrap">
                                    <input disabled id="jumlah_permintaan_disabled" name="jumlah_permintaan" type="text" class="jumlah_permintaan_disabled form-control"
                                        placeholder="Cth: 21">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <label class="form-label">Data Baru</label>
                            <div class="dropdown-divier"></div>
                            {{-- <form id="formEdit" method="POST" enctype="multipart/form-data" class="form-validate is-alter">
                                @csrf --}}
                                <div class="form-group">
                                    <label class="form-label">Tgl. Permintaan</label>
                                    <div class="form-control-wrap">
                                        <div class="form-icon form-icon-left">
                                            <em class="icon ni ni-calendar"></em>
                                        </div>
                                        <input name="tanggal_permintaan" type="text" class="tanggal_permintaan_update form-control date-picker"
                                            id="datepicker3" data-date-format="dd-mm-yyyy" value="{{ date('Y-m-d') }}" readonly
                                            onclick="this.val({{ date('Y-m-d') }})">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Label</label>
                                    <div class="form-control-wrap">
                                        <select id="label_update" name="label" class="form-control" data-search="on">
                                            <option value="default_option" disabled selected>- Cari Label -</option>
                                            @if (empty($listLabels2))
                                                {{-- Empty State --}}
                                            @else
                                                @foreach ($listLabels2 as $listLabels2)
                                                    <option value="{{ $listLabels2->id }}">{{ $listLabels2->label }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group mt-2">
                                    <label class="form-label" for="email-address">Shift</label>
                                    <div class="form-control-wrap">
                                        <select id="shift_update" name="shift" class="form-control" data-search="on">
                                            <option value="default_option" disabled selected>- Pilih Shift -</option>
                                            <option value="1">Shift 1 (08.00 - 16.00 WIB)</option>
                                            <option value="2">Shift 2 (15.00 - 20.00 WIB)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Jumlah Permintaan Karung</label>
                                    <div class="form-control-wrap">
                                        <input id="jumlah_permintaan_update" name="jumlah_permintaan" type="text" class="form-control"
                                            placeholder="Cth: 21">
                                    </div>
                                </div>
                                <div class="form-group text-right">
                                    <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                                    <button type="submit" class="button-update-transfer btn btn-lg btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="print">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Data Transfer Produksi</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Tanggal Kedatangan</label>
                            <div class="input-group form-control-wrap">
                                <div class="input-daterange date-picker-range input-group"> <input type="text"
                                        class="form-control" />
                                    <div class="input-group-addon">TO</div> <input type="text" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="form-control" data-search="on">
                                    <option value="" selected disabled>- Pilih Label -</option>
                                    <option value="">Label 1</option>
                                    <option value="">Label 2</option>
                                    <option value="">Label 3</option>
                                    <option value="">Label 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em
                                            class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-success"><em
                                            class="icon ni ni-file-xls mr-2"></em>Excel</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/datepicker/1.0.10/datepicker.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        function reloadCountTransferProduction(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-transfer-produksi') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-transfer-produksi').html();
                },
                success:function(data) {
                    $('.count-total-transfer-produksi').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }
        $(document).ready(function () {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $('#label').SumoSelect({
                search: true,
                searchText: 'Search Label',
                placeholder: 'Select Label'
            });
            $('#label_update').SumoSelect({
                search: true,
                searchText: 'Search Label',
                placeholder: 'Select Label'
            });
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('all-transfer-produksi') }}",
                columns: [
                // {data: 'id', name: 'productions.id', orderable:true, searchable:false},
                {data: 'tanggal_permintaan', name: 'productions.tanggal_permintaan', orderable:true, searchable:true},
                {data: 'label', name: 'labels', orderable:true, searchable:true},
                {data: 'shift', name: 'productions.shift', orderable:true, searchable:true},
                {data: 'jumlah_permintaan', name: 'productions.jumlah_permintaan', orderable:true, searchable:true},
                {data: 'keterangan', name: 'created_by', orderable:true, searchable:false},
                {data: 'action', name: 'action', orderable:false, searchable:false}
                ]
            });
            /* $(".form-select").select2(); */
            /* $('#datepicker').datepicker({
                minDate: '+1d',
                todayHighlight: true,
                autoClose: true
            }); */
            $(document).on('click', '.edit-data', function() {
                var id = $(this).data('id');
                var tanggal_permintaan = $(this).data('tanggal-permintaan');
                var label = $(this).data('label');
                var shift = $(this).data('shift');
                var jumlah_permintaan = $(this).data('jumlah-permintaan');
                $('.tanggal_permintaan_disabled').val(tanggal_permintaan);
                $('.label_disabled').val(label);
                if(shift = 1) {
                    $('.shift_disabled').val('Shift 1 (08.00 - 16.00 WIB)');
                }
                else if(shift = 2) {
                    $('.shift_disabled').val('Shift 2 (15.00 - 20.00 WIB)');
                }
                else {
                    $('.shift_disabled').val(shift);
                }
                $('.jumlah_permintaan_disabled').val(jumlah_permintaan);
                var url = '{{ route('update-transfer-produksi', ':id') }}';
                url = url.replace(':id', id);
                $('.button-update-transfer').on('click', function () {
                    var tanggal_permintaan = $('.tanggal_permintaan_update').val();
                    var label = $('#label_update').val();
                    var shift = $('#shift_update').val();
                    var jumlah_permintaan = $('#jumlah_permintaan_update').val();
                    $.ajax({
                        url: url,
                        method: 'GET',
                        enctype: 'multipart/form-data',
                        data: {
                            tanggal_permintaan: tanggal_permintaan,
                            label: label,
                            shift: shift,
                            jumlah_permintaan: jumlah_permintaan
                        },
                        async: false,
                        dataType: 'json',
                        beforeSend: function() {},
                        success:function(data) {
                            if(data.code == 0) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountTransferProduction();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'error',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 5000,
                                    toast: true
                                });
                                //error.play();
                                //clearconsole();
                            } else if (data.code == 1) {
                                $('.tanggal_permintaan').val('{{ date('Y-m-d') }}');
                                $('#label').val('');
                                $('#shift').val('');
                                $('#jumlah_permintaan').val('');
                                $('.button-close-modal').trigger('click');
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountTransferProduction();
                                reloadDotsNotifications();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'success',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 3000,
                                    toast: true
                                });
                                //success.play();
                                //clearconsole();
                            }
                        },
                        error: function(data, xhr, status, error) {
                            errorMessageToast();
                            //error.play();
                            //clearconsole();
                        }
                    });
                });
            });
            $(document).on('click', '.delete-data', function() {
                var id = $(this).data('id');
                var url = '{{ route('hapus-transfer-produksi', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus data ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Hapus',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            method: 'GET',
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                            },
                            async: false,
                            dataType: 'json',
                            beforeSend: function() {},
                            success:function(data) {
                                if(data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountTransferProduction();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 5000,
                                        toast: true
                                    });
                                    //error.play();
                                    //clearconsole();
                                } else if (data.code == 1) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountTransferProduction();
                                    reloadDotsNotifications();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'success',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    //success.play();
                                    //clearconsole();
                                }
                            },
                            error: function(data, xhr, status, error) {
                                errorMessageToast();
                            }
                        });
                    } else if (result.isDenied) {
                        reloadCountTransferProduction();
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Data tidak dihapus',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true
                        });
                    }
                });
            });
            $('.button-save-transfer').on('click', function () {
                var tanggal_permintaan = $('.tanggal_permintaan').val();
                var label = $('#label').val();
                var shift = $('#shift').val();
                var jumlah_permintaan = $('#jumlah_permintaan').val();
                $.ajax({
                    url: '{{ route('tambah-transfer-produksi') }}',
                    method: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        tanggal_permintaan: tanggal_permintaan,
                        label: label,
                        shift: shift,
                        jumlah_permintaan: jumlah_permintaan
                    },
                    async: false,
                    dataType: 'json',
                    beforeSend: function() {},
                    success:function(data) {
                        if(data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountTransferProduction();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.tanggal_permintaan').val('{{ date('Y-m-d') }}');
                            $('#label').val('');
                            $('#shift').val('');
                            $('#jumlah_permintaan').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountTransferProduction();
                            reloadDotsNotifications();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //success.play();
                            //clearconsole();
                        }
                    },
                    error: function(data, xhr, status, error) {
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
            });
        });
    </script>
@endsection
