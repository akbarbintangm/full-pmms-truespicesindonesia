@extends('layouts.app')

@section('title-page')
    Detail Label Print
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
    active current-page
@endsection
@section('label-menu-content')
    menu-active
@endsection
@section('label-menu')
    active
@endsection
@section('label-baku-menu-item')
    active current-page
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
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('label-print') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Label Print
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
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataLabel->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                <h5 class="card-title">{{ $dataLabel->kode_bahan_baku }} -
                                                                    {{ $dataLabel->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataLabel->kode_supplier }}
                                                                    - {{ $dataLabel->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 text-right">
                                                                <h5 class="card-title">Total Karung : <b class="total-sack">{{-- {{ $countTotalDetailLabel }} --}}</b> Bag</h5>
                                                                {{-- <p class="card-text">Total Berat Estimasi : {{ $dataLabel->berat_estimasi }} Kg
                                                                </p>
                                                                <p class="card-text">Total Berat Aktual : 0 Kg
                                                                </p> --}}
                                                            </div>
                                                            <div class="col-xxl-4 my-3">
                                                                <div class="row g-4">
                                                                    <div class="col-sm-6 col-xxl-12">
                                                                        <div
                                                                            class="nk-order-ovwg-data buy border-lighter rounded-lg">
                                                                            <div class="amount text-dark">
                                                                                {{ $dataLabel->berat_estimasi }}
                                                                                <small
                                                                                    class="currenct currency-usd">Kg</small>
                                                                            </div>
                                                                            <div class="title"><em
                                                                                    class="icon ni ni-arrow-down-left"></em>
                                                                                Total Berat Estimasi</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6 col-xxl-12">
                                                                        <div
                                                                            class="nk-order-ovwg-data sell border-lighter rounded-lg">
                                                                            <div class="amount text-dark"><b class="total-actual">{{-- {{ $countTotalWeightEstimation }} --}}</b>
                                                                                <small
                                                                                    class="currenct currency-usd">Kg</small>
                                                                            </div>
                                                                            <div class="title"><em
                                                                                    class="icon ni ni-arrow-up-left"></em>
                                                                                Total Berat Aktual</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div><!-- .col -->
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <div class="row">
                                                                    <div class="col-xl-8">
                                                                        <div class="form-control-wrap">
                                                                            <label for=""><span class="iconify mr-1"
                                                                                    data-icon="healthicons:weight-outline"></span>Berat
                                                                                Sak (Kg)</label>
                                                                            <div class="form-control-select">
                                                                                <select class="form-control sak-select">
                                                                                    <option value="default_option" disabled>
                                                                                        - Berat Sak (Kg) -</option>
                                                                                    <option value="0.2">0.2 Kg</option>
                                                                                    <option value="0.5">0.5 Kg</option>
                                                                                    <option value="1.0">1.0 Kg</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right my-3">
                                                                    <em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataLabel->created_by }}
                                                                    <br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s', strtotime($dataLabel->created_at)) }}
                                                                    WIB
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
                                                <form action="{{ route('save-detail-label-print', ['id' => $dataLabel->id ]) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="text-right">
                                                        <button class="add-first-row btn btn-info mb-3 text-right"><em class="icon ni ni-plus"></em>Tambah Label</button>
                                                        <a href="#" class="btn btn-primary mb-3 text-right"><em
                                                                class="icon ni ni-printer"></em><span>Print Label</span>
                                                        </a>
                                                        <button type="submit" class="btn btn-secondary mb-3 text-right"><em class="icon ni ni-chevron-right-fill-c"></em><span>Simpan</span></button>
                                                    </div>
                                                    <table id="table" class="datatable-init table">
                                                        <thead>
                                                            <tr>
                                                                <th>
                                                                    <div class="custom-control custom-control-sm custom-checkbox">
                                                                        <input type="checkbox" class="custom-control-input" id="checkall">
                                                                        <label class="custom-control-label" for="checkall"></label>
                                                                    </div>
                                                                </th>
                                                                <th>No. Bag</th>
                                                                <th>Berat Bruto (Kg)</th>
                                                                <th>Berat Sak (Kg)</th>
                                                                <th>Berat Netto (Kg)</th>
                                                                <th>Aksi</th>
                                                                <th></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                        </tbody>
                                                    </table>
                                                </form>
                                                {{-- <button type="#" id="tambahbarang" class="btn btn-success edit"  style="float: right" >+ Tambah barang</button><br><br>
                                                    <div class="box-body" id="container">
                                                    <table id="tablebarangpengiriman" class="table table-bordered table-striped display nowrap perhitungan" >
                                                        <thead>
                                                        <tr>
                                                        <th>Nama Barang</th>
                                                        <th>Partai</th>
                                                        <th>Qty(coly)</th>
                                                        <th>Tonase/Meter</th>
                                                        <th>P (CM)</th>
                                                        <th>L (CM)</th>
                                                        <th>T (CM)</th>
                                                        <th>Kubikasi (CM <sup>3</sup>)</th>
                                                        <th>Kubikasi (M <sup>3</sup>)</th>
                                                        <th>action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody id="bodybarang" >
                                                            <tr>
                                                                <td><input type="text" id="namabarang-0" name="barang[0][namabarang]"  data-idx="0" required> </td>
                                                            <td><input style="resize:none;width:70px;height:27px;" type="text" id="partai-0" name="barang[0][partai]"  data-idx="0" required> </td>
                                                                <td><input style="resize:none;width:70px;height:27px;"type="number" id="qty-0" name="barang[0][qty]" class="input-change"  data-idx="0" onkeypress="return isNumberKey(event);" required></td>
                                                            <td> <select class="form-control" id="tonasemeter-0" name="barang[0][tonasemeter]" data-idx="0"> <option value="Centi Meter" required>Centi Meter</option><option value="Meter" required>Meter</option><option value="Tonase">Tonase</option></select></td>
                                                                <td><input style="resize:none;width:70px;height:27px;" type="number" step='0.001' value='0.000' placeholder='0.000' id="panjang-0" name="barang[0][panjang]" class="input-change"  data-idx="0" required ></td>
                                                                <td><input style="resize:none;width:70px;height:27px;" type="number" step='0.001' value='0.000' placeholder='0.000' id="lebar-0" name="barang[0][lebar]"  class="input-change"  data-idx="0" required></td>
                                                                <td><input style="resize:none;width:70px;height:27px;" type="number" step='0.001' value='0.000' placeholder='0.000' id="tinggi-0" name="barang[0][tinggi]"  class="input-change"  data-idx="0" required></td>
                                                            <td><input style="resize:none;width:100px;height:27px;" type="text" id="hasilcm-0" step='0.001' value="0.000" name="barang[0][hasilcm]" class="input-change"  data-idx="0"  readonly="readonly"></td>
                                                                <td><input style="resize:none;width:100px;height:27px;"type="text" id="hasil-0" step='0.001' value="0.000" name="barang[0][hasil]" class="input-change"  data-idx="0"  readonly="readonly"></td>
                                                            <td></td>
                                                            </tr>
                                                        </tbody>
                                                        <tfoot id="footbarang">
                                                        <tr>
                                                            <td></td>
                                                            <td style="text-align: right;"><b>TOTAL QTY</b></td>
                                                            <td><input style="resize:none;width:70px;height:27px;" type="text" id="totalqtycoly"class="totalqtycoly" name="totalqtycoly" disabled="disabled" ></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td style="text-align: right;"><b>TOTAL (CM <sup>3</sup>/ M <sup>3</sup>)</b></td>
                                                            <td><input style="resize:none;width:100px;height:27px;" type="text" id="totalkubikasicm" class="totalkubikasicm" name="totalkubikasicm" disabled="disabled"></td>
                                                            <td><input style="resize:none;width:100px;height:27px;" type="text" id="totalkubikasi" class="totalkubikasi" name="totalkubikasi" disabled="disabled" ></td>
                                                            <td></td>
                                                        </tr>
                                                        </tfoot>
                                                    </table> --}}
                                            </div>
                                        </div><!-- .card-preview -->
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

    {{-- <div class="modal fade" tabindex="-1" id="add-karung">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Karung</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label class="form-label">No. Urut Sak (Terakhir)</label>
                                    <input type="number" class="form-control" id="pay-amount" placeholder="0003"
                                        disabled>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label class="form-label">Jumlah Karung</label>
                                    <input type="number" class="form-control" id="pay-amount" placeholder="Cth: 10">
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- <div class="modal fade" tabindex="-1" id="add-photo">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambahkan Foto</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <input type="file" class="dropify" data-height="250">
                        </div>
                        <div class="form-group text-center">
                            <button type="button" data-target="#live-camera" data-toggle="modal"
                                class="btn btn-sm btn-primary"><em class="icon ni ni-camera mr-2"></em>Use
                                Camera</button>
                            <button type="submit" class="btn btn-sm btn-secondary"><em
                                    class="icon ni ni-camera mr-2"></em>Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- <div class="modal fade" tabindex="-1" id="live-camera">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Use Camera</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group text-center">
                            <div class="btn-group btn-group-toggle mb-3 btn-primary" data-toggle="buttons">
                                <label class="btn btn-primary active">
                                    <input type="radio" name="options" value="1" autocomplete="off" checked>
                                    Front Camera
                                </label>
                                <label class="btn btn-secondary">
                                    <input type="radio" name="options" value="2" autocomplete="off"> Back Camera
                                </label>
                            </div>
                        </div>
                        <video id="preview"></video>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-lg btn-primary rounded-xl mt-3"><em
                                    class="icon ni ni-focus"></em></button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- <div class="modal fade" tabindex="-1" id="modal-view">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Foto</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('lib/images/gfx/e.png') }}" class="img-thumbnail" alt="">
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

@section('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <script type="text/javascript">
        var popupWindow = null;
        function centeredPopup(url, winName, w, h, scroll) {
            LeftPosition = (screen.width) ? (screen.width - w) / 2 : 0;
            TopPosition = (screen.height) ? (screen.height - h) / 2 : 0;
            settings =
                'height=' + h + ',width=' + w + ',top=' + TopPosition + ',left=' + LeftPosition + ',scrollbars=' + scroll +
                ',resizable'
            popupWindow = window.open(url, winName, settings)
        }

        var scntDiv = $('.table-body');
        var i = $('.table-body tr').length + 1;
        var loop = 0;
        $('.total-actual').html(0);
        $('.total-sack').html(0);

        /* Add Rows */
        $('.add-first-row').on('click', function() {
            loop ++;
            var url = '{{ route('print-label', ['id' => $dataLabel->id, ':sid' ]) }}';
            url = url.replace(':sid', i);
            scntDiv.append(`
            <tr>
                <td style="width: 5px;">
                    <div class="custom-control custom-control-sm custom-checkbox">
                        <input data-idx="`+loop+`" id="check-`+loop+`" name="label[`+loop+`][check]" type="checkbox" class="custom-control-input">
                        <label class="custom-control-label" for="check-`+loop+`"></label>
                    </div>
                </td>
                <td><b id="number-`+loop+`">`+i+`</b> <input type="text" id="loop-delete" class="loop-delete" name="loop-delete" value="`+loop+`" hidden ></td>
                <td>
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input data-idx="`+loop+`" id="berat-bruto-`+loop+`" name="label[`+loop+`][berat_bruto]" type="number" class="form-control form-control-xl form-control-outlined" placeholder="0">
                        </div>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input data-idx="`+loop+`" id="berat-sak-`+loop+`" name="label[`+loop+`][berat_sak]" type="number" class="form-control form-control-xl form-control-outlined" readonly placeholder="0">
                        </div>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input data-idx="`+loop+`" id="berat-netto-`+loop+`" name="label[`+loop+`][berat_netto]" type="number" class="form-control form-control-xl form-control-outlined" readonly placeholder="0">
                        </div>
                    </div>
                </td>
                <td>
                    <a href="`+url+`" onclick="centeredPopup(this.href,'myWindow','1024','600','yes');return false" class="btn btn-primary mb-3 text-right"><em class="icon ni ni-printer-fill"></em></a>
                </td>
                <td>
                    <a class="delete-row btn btn-danger mb-3 text-right"><em class="icon ni ni-cross"></em></a>
                </td>
            </tr>
            `);
            i++;
            $('.total-sack').html(i-1);
            return false;
        });

        $(document).on('input', '.form-control', function() {
            var i;
            var idx = $(this).data('idx');
            var idxmax = 0;
            $(".table-body tr td input[data-idx]").each(function(){
                var value = $(this).attr("data-idx");
                idxmax = idxmax < value ? value : idxmax;
            });
            var berat_bruto = $('#berat-bruto-'+idx).val();
            var berat_sak = $('#berat-sak-'+idx).val();
            var berat_netto = $('#berat-netto-'+idx).val();
            var total_netto = berat_bruto - berat_sak;
            $('.sak-select').on('change', function() {
                $('#berat-sak-'+idx).val($('.sak-select').val());
            });
            $('#berat-bruto-'+idx).on('keyup', function() {
                $('#berat-netto-'+idx).val(total_netto);
            });
            $('#berat-netto-'+idx).val(total_netto);

            for(i=0; i<=idxmax; i++)
            {
                var all_netto = 0;
                var total_all_netto = $('#berat-netto-'+i).val()||0;
                all_netto+=total_all_netto;
            }
            $('.total-actual').html(all_netto);
        });

        /* Delete Rows */
        $(document).on('click', '.delete-row', function() {
            var id = $(this).closest('tr').find('#loop-delete').val();
            var netto_before = $('.total-actual').html();
            var berat_netto = $('#berat-netto-'+id).val();
            var berat_netto_delete = netto_before-berat_netto;
            if (i > 1) {
                $(this).closest('tr').remove();
                $(this).parent().parent().remove();
                i--;
            }
            $('.total-sack').html(i-1);
            $('.total-actual').html(berat_netto_delete);
            return false;
        });
    </script>

{{-- <script type="text/javascript">
    var scntDiv = $('#bodybarang');
    var i = $('#bodybarang tr').length + 1;
    var loop = 0;

    $('#tambahbarang').click(function() {
        loop ++;
        scntDiv.append(`
            <tr>
                <td><input type="text" id="namabarang-`+loop+`" name="barang[`+loop+`][namabarang]" data-idx="`+loop+`" required> <input type="text" id="idloopdelete" class="idloopdelete" name="idloopdelete" value="`+loop+`" hidden ></td>
              <td><input style="resize:none;width:70px;height:27px;" type="text" id="partai-`+loop+`" name="barang[`+loop+`][partai]" data-idx="`+loop+`" required></td>
                <td><input style="resize:none;width:70px;height:27px;" type="number" id="qty-`+loop+`" name="barang[`+loop+`][qty]" class="input-change" data-idx="`+loop+`" required></td>
              <td><select class="form-control" id="tonasemeter-`+loop+`" name="barang[`+loop+`][tonasemeter]" data-idx="`+loop+`">  <option value="Centi Meter" required>Centi Meter</option><option value="Tonase">Tonase</option><option value="Meter">Meter</option> </select></td>
                <td><input style="resize:none;width:70px;height:27px;" type="number" step='0.001' value='0.000' placeholder='0.000' id="panjang-`+loop+`" name="barang[`+loop+`][panjang]" class="input-change" data-idx="`+loop+`" required></td>
                <td><input style="resize:none;width:70px;height:27px;" type="number" step='0.001' value='0.000' placeholder='0.000' id="lebar-`+loop+`" name="barang[`+loop+`][lebar]"  class="input-change" data-idx="`+loop+`" required></td>
                <td><input style="resize:none;width:70px;height:27px;" type="number" step='0.001' value='0.000' placeholder='0.000' id="tinggi-`+loop+`" name="barang[`+loop+`][tinggi]"  class="input-change" data-idx="`+loop+`" required></td>
              <td><input style="resize:none;width:100px;height:27px;" type="text" id="hasilcm-`+loop+`" name="barang[`+loop+`][hasilcm]" step='0.001' value="0.000" class="input-change" data-idx="`+loop+`" readonly="readonly"></td>
                <td><input style="resize:none;width:100px;height:27px;" type="text" id="hasil-`+loop+`" name="barang[`+loop+`][hasil]" step='0.001' value="0.000"class="input-change" data-idx="`+loop+`" readonly="readonly"></td>
                <td><button type="button" id="deleteitem" class="btn btn-danger delete" style="display: block; margin: auto;""><i class="fa fa-trash"></i></button></td>
            </tr>
            `);
        i++;
        return false;
    });

    $(document).on('input', '.input-change', function()
    {
       var selectedlistcont = $("#listcontainer").val();
       var totalpenjumlahankubikasi =0;
       var totalpenjumlahankubikasicm =0;
       var totalpenjumlahanqty = 0;
       var idx = $(this).data('idx');
       var qty = $('#qty-' + idx).val();
       var panjang = $('#panjang-'+idx).val();
       var lebar =  $('#lebar-'+idx).val();
       var tinggi =  $('#tinggi-'+idx).val();
       var volume = qty*(panjang*lebar*tinggi);
       var decimal = volume.toFixed(2);
       // Mencari max index (idx) untuk perhitungan total kubikasi cm/m agar tidak salah apabila change p x l x t  di index manapun
       var idxmax = 0;
        $("#bodybarang tr td input[data-idx]").each(function(){
           var value = $(this).attr("data-idx");
           idxmax = idxmax < value ? value : idxmax;
        });
        // console.log('indexxx'+max);
        // end max index

       // $('#hasil-'+idx).val(decimal);
       $('#hasil-'+idx).val((decimal/1000000).toFixed(3));
       $('#hasilcm-'+idx).val(decimal);

       var i;
       for(i=0; i<=idxmax; i++)
       {

        var hasilm3 = $('#hasil-'+i).val();
        var hasilcm3 = $('#hasilcm-'+i).val();
        var totalkubikasi = parseFloat(hasilm3)|| 0;
        var totalkubikasicm = parseFloat(hasilcm3) || 0;
        var totalqty = parseFloat($('#qty-'+i).val()) || 0;


        totalpenjumlahankubikasi+=totalkubikasi;
        totalpenjumlahankubikasicm+=totalkubikasicm;
        totalpenjumlahanqty+=totalqty;
       }

       // IF ELSE untuk selected list container yang ada di db temp
       if (selectedlistcont==" ") {
        var sisa = $(".btsminimtampil").val()-totalpenjumlahankubikasi;
       }
       else
       {
        // acuan pada input sisahide untuk pengurangan
        var sisa = $(".sisahide").val()-totalpenjumlahankubikasi;
       }
       // console.log(sisa);
       var decimaltotalm3 = totalpenjumlahankubikasi.toFixed(3);
       var decimaltotalcm3 = totalpenjumlahankubikasicm.toFixed(3);

       // total kubikasi cm3
       $('.totalkubikasicm').val(decimaltotalcm3);

       // alert(decimaltotalcm3);

       // total kubikasi m3
       $('.totalkubikasi').val(decimaltotalm3);

       // alert(decimaltotalm3);

       // total qty/coly
       $(".totalqtycoly").val(totalpenjumlahanqty);

       //untuk di tampilkan
       $('.sisatampil').val(sisa.toFixed(3));

       //untuk di update di table jenis_container update
       $('.sisatampilupdatedb').val(sisa.toFixed(3));

       //$('#btsminim').val($("#batasminimum").val()+' ('+sisa+')');



    });

    //remove
    $(document).on('click', '.delete', function() {
      var id = $(this).closest('tr').find('#idloopdelete').val();

      var totalkubikasidelete= $(".totalkubikasi").val();
      var totalkubikasideletecm= $(".totalkubikasicm").val(); //untuk cm
      var totalqtydelete = $(".totalqtycoly").val();
      var sisatampildelete = $(".sisatampil").val();


      var qty = $("#qty-"+id).val();
      var kubikasi = $("#hasil-"+id).val();
      var kubikasicm = $("#hasilcm-"+id).val(); // untuk cm


      var kubikasiafterdelete = totalkubikasidelete-kubikasi;
      var kubikasiafterdeletecm = totalkubikasideletecm-kubikasicm;
      var qtyafterdelete = totalqtydelete-qty;
      var sisatampilafterdelete = parseFloat(sisatampildelete+kubikasi);

       // total kubikasi after delete dalam M
       $('.totalkubikasi').val(kubikasiafterdelete.toFixed(3));

       // total kubikasi after delete dalam CM
       $('.totalkubikasicm').val(kubikasiafterdeletecm.toFixed(3));

       // total qty/coly after delete
       $(".totalqtycoly").val(qtyafterdelete);

       // sisa tampil after delete
       $(".sisatampil").val(sisatampilafterdelete.toFixed(3));

        if (i > 2) {
            $(this).closest('tr').remove();
            $(this).parent().parent().remove();
            i--;
        }
        return false;

    });
    </script> --}}

@endsection
