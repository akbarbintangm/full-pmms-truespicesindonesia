@extends('layouts.app')

@section('title-page')
    Detail Transfer Produksi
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
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('transfer-produksi') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Transfer Produksi
                                        </h3>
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
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <!-- With Footer Header -->
                                                <div class="card card-bordered">
                                                    <div
                                                        class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataDetailProductions->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">{{ $dataDetailProductions->kode_bahan_baku }} - {{ $dataDetailProductions->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataDetailProductions->kode_supplier }} - {{ $dataDetailProductions->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung : <b class="total-sack"></b> Bag</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <p class="form-label"><span><em class="icon ni ni-info mr-2"
                                                                            data-toggle="tooltip"
                                                                            title="Berat Sak (Kg)"></em></span>{{ $countTotalSackWeight->berat_sak }} Kg</p>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right">
                                                                    <em class="icon ni ni-user-alt mr-2"></em>{{ $dataDetailProductions->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s', strtotime($dataDetailProductions->created_at)) }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <p class="form-label text-danger blink">
                                                    <span class="iconify mr-1" data-icon="clarity:warning-standard-solid" data-width="20"></span>
                                                    Arahkan kursor ke field tersebut, untuk memulai scan label!
                                                </p>
                                                <form action="">
                                                    <div class="row">
                                                        <div class="form-group col-10">
                                                            <input type="text" name="searchbarcode" id="searchbarcode" class="searchbarcode form-control form-control-xl form-control-outlined outlined" placeholder="Klik disini, untuk melakukan scan label">
                                                        </div>
                                                        <a href="{{-- {{ route('mesin-cracking') }} --}}" class="save-all-row btn btn-primary mb-4 col-2" style="font-size: 1.2em">
                                                            <em class="icon ni ni-chevron-right-fill-c"></em>
                                                            <span>Simpan</span>
                                                        </a>
                                                    </div>
                                                    <table class="{{-- datatable-init --}} table">
                                                        <thead>
                                                            <tr>
                                                                <th>No. Urut Sak</th>
                                                                <th>Berat Bruto (Kg)</th>
                                                                <th>Berat Sak (Kg)</th>
                                                                <th>Berat Netto Bahan Baku (Kg)</th>
                                                                <th>Berat Bersih (Kg)</th>
                                                                <th>Susut (Kg)</th>
                                                                <th>Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                        </tbody>
                                                    </table>
                                                </form>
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
@endsection

@section('script')
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
    });

    var scntDiv = $('.table-body');
    var i = $('.table-body tr').length + 1;
    var loop = 0;

    $('.total-sack').html(0);
    $('.save-all-row').attr('disabled','disabled').attr('title','Anda harus mengisi dan print beberapa label terlebih dahulu');
    $('.reset-all-row').attr('disabled','disabled');

    /* Add Rows */
    $('.searchbarcode').on('input', function() {
        /* handle a key value being entered by either keyboard or scanner */
        /* let inputStart, inputStop;
        $('.searchbarcode')[0].onpaste = e => e.preventDefault();
        var lastInput
        let checkValidity = () => {
            if ($('.searchbarcode').val().length < 0) {
                $('.searchbarcode').val('')
            } else { }
            timeout = false
        }
        let timeout = false
        $('.searchbarcode').keypress(function (e) {
            if (performance.now() - lastInput > 50) {
                $('.searchbarcode').val('')
            }
            lastInput = performance.now();
            if (!timeout) {
                timeout = setTimeout(checkValidity, 50)
            }
        }); */
        /* Search Data */
        var barcode = $('.searchbarcode').val();
        var url_search_barcode = "{{ route('cari-transfer-produksi', ['id' => $dataDetailProductions->id]) }}";
        $.ajax({
            url: url_search_barcode,
            type: 'GET',
            enctype: 'multipart/form-data',
            data: {
                'searchbarcode' : barcode
            },
            dataType: 'json',
            async: false,
            success: function(response) {
                console.log(response);
                loop ++;
                $('.save-all-row').attr('disabled','disabled');
                scntDiv.append(`
                <tr>
                    <td><b id="number-`+loop+`">`+i+`</b> <input type="text" id="loop-delete" class="loop-delete" name="loop-delete" value="`+loop+`" hidden ></td>
                    <td>
                        <div class="form-group">
                            <input data-idx="`+loop+`" id="berat-bruto-`+loop+`" name="transfer[`+loop+`][berat_bruto]" type="number" class="form-control form-control-xl form-control-outlined" placeholder="0">
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <input data-idx="`+loop+`" id="berat-sak-`+loop+`" name="transfer[`+loop+`][berat_sak]" type="number" class="form-control form-control-xl form-control-outlined" placeholder="0" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <input data-idx="`+loop+`" id="berat-netto-`+loop+`" name="transfer[`+loop+`][berat_netto]" type="number" class="form-control form-control-xl form-control-outlined" placeholder="0" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <input data-idx="`+loop+`" id="berat-bersih-`+loop+`" name="transfer[`+loop+`][berat_bersih]" type="number" class="form-control form-control-xl form-control-outlined" placeholder="0" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <input data-idx="`+loop+`" id="berat-susut-`+loop+`" name="transfer[`+loop+`][berat_susut]" type="number" class="form-control form-control-xl form-control-outlined" placeholder="0" readonly>
                        </div>
                    </td>
                    <td>
                        <button type="button" class="reset-selected-row btn-block btn btn-danger">
                            <em class="icon ni ni-undo"></em>
                        </button>
                    </td>
                </tr>
                `);
                i++;
                $('.total-sack').html(i-1);
            },
            error: function(err) {
                console.log(err);
            }
        });

        return false;
    });

    /* Reset Rows and Choose Sack weight*/
    $('.reset-selected-row').on('click', function() {
        /* Input reseted */
    });
</script>
@endsection
