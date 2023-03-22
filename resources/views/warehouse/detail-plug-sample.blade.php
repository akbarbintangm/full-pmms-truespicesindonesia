@extends('layouts.app')

@section('title-page')
    Detail Sample [ {{ date('l, d/m/Y', strtotime($dataSample->date_sample)) }} / {{ $dataSample->shift }} ]
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('wip-menu-item')
@endsection
@section('wip-menu-content')
    menu-active
@endsection
@section('wip-menu')
    active
@endsection
@section('wip-data-menu-item')
@endsection
@section('as-menu-item')
    active current-page
@endsection

@section('meta-link')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endsection

@section('content')
    @include('layouts.sidebar')
    <div class="nk-main">
        <div class="nk-wrap">
            @include('layouts.header')
            <div class="nk-content">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('plug-sample') }}"><em class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Sample QC
                                        </h3>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu" href="#"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button class="btn btn-dark button-modal-sh-rapid-uv" data-target="#modal-sh-rapid-uv" data-toggle="modal" type="button"><em class="icon ni ni-package"></em><span>Penggabungan Sisa Hasil</span></button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card card-bordered">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                <h5 class="card-title">{{ date('l, d/m/Y', strtotime($dataSample->date_sample)) }}</h5>
                                                                <p class="card-text"><em class="icon ni ni-clock mr-2"></em>{{ $dataSample->shift }}</p>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 text-right">
                                                                <h5 class="card-title">Total :
                                                                    <b class="count-total-detail-sample">{{ $countDataDetailSample }}</b> Karung
                                                                </h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-footer border-top text-muted">
                                                    <div class="row">
                                                        <div class="col-xl-4">
                                                        </div>
                                                        <div class="col-xl-8">
                                                            <p class="card-text my-1 text-right">
                                                                <em class="icon ni ni-user-alt mr-2"></em>{{ $dataSample->created_by }}
                                                                <br><em class="icon ni ni-calendar mr-2"></em>{{ date('l, d M Y H:i:s', strtotime($dataSample->created_at)) }} WIB
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="card card-preview">
                                        <div class="card-inner">
                                            <div class="row">
                                                <div class="col-lg-4 mt-2 mb-2 text-left">
                                                </div>
                                                <div class="col-lg-4 mt-2 mb-2 text-right">
                                                </div>
                                                <div class="col-lg-4 mt-2 mb-2 text-right">
                                                    <button class="button-destroy-sample btn btn-danger btn-lg btn-block" disabled><i class="ni ni-trash mr-2"></i> Hapus Sample</button>
                                                </div>
                                            </div>
                                            <div class="table-responsive-xl">
                                                <table class="w-100 table">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <div class="custom-control custom-control-sm custom-checkbox">
                                                                    <input autocomplete="off" class="custom-control-input check-all form-control" id="check-all" type="checkbox">
                                                                    <label class="custom-control-label" for="check-all"></label>
                                                                </div>
                                                            </th>
                                                            <th>Label</th>
                                                            <th>Berat Karung (Kg)</th>
                                                            <th>Sample Karung (Kg)</th>
                                                            <th>Hasil Sample Karung (Kg)</th>
                                                            <th>Status</th>
                                                            <th>Save</th>
                                                            <th>Print</th>
                                                            <th>Reset</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-body">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </div>
    <div class="modal fade" id="modal-sh-rapid-uv">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Penggabungan Sisa Hasil</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <a class="nav-link active tab-rapid-test" data-toggle="tab" href="#rapid-test">Rapid Test</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link tab-uv" data-toggle="tab" href="#uv">Ultraviolet</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane table-responsive-lg active" id="rapid-test">
                            <h4 class="code-label-rt"><em class="ni ni-scan mr-2"> Y.NMSAB.OK.BLABLABLA </em></h4>
                            <div class="form-group">
                                <label class="form-label" for="default-01">Kode Produk</label>
                                <div class="form-control-wrap">
                                    <input class="form-control code-product-rapid-test" id="default-01" placeholder="" type="text">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Produk Bahan Baku UV</label>
                                        <div class="form-control-wrap">
                                            <input class="form-control name-product-rapid-test" id="default-01" placeholder="" type="text">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Ketentuan Karung</label>
                                        <div class="form-control-wrap">
                                            <select class="form-select form-control sack-select-rapid-test" data-search="on" id="">
                                                <option disabled selected value="- Pilih Berat Karung - ">- Pilih Berat Karung - </option>
                                                <optgroup label="Tanpa Karung"></optgroup>
                                                <option value="0.00">0 Kg</option>
                                                <optgroup label="Bunga Pala / Mace"></optgroup>
                                                <option value="10.04">10,04 Kg</option>
                                                <optgroup label="Nutmeg Fruit"></optgroup>
                                                <option value="10.05">10,05 Kg</option>
                                                <optgroup label="Shell"></optgroup>
                                                <option value="15.00">15 Kg</option>
                                                <optgroup label="Pala"></optgroup>
                                                <option value="25.10">25,1 Kg</option>
                                                <option value="50.20">50,2 Kg</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Berat Bahan Baku UV (Kg)</label>
                                        <div class="form-control-wrap">
                                            <input class="form-control weight-product-rapid-test" id="default-01" placeholder="Cth: 10" type="number">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Hasil Pembagian</label>
                                        <div class="form-control-wrap">
                                            <div class="input-group">
                                                <input aria-describedby="inputGroup-sizing-default" aria-label="Default" class="form-control deviation-product-rapid-test" readonly type="number">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="inputGroup-sizing-default">Karung</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="form-group">
                                <label class="form-label">Sisa Hasil Pembagian <span><em class="icon ni ni-info" data-toggle="tooltip" title="Sisa Hasil akan"></em></span></label>
                                <div class="card card-preview text-light bg-transparent">
                                    <div class="card-inner text-light text-center">
                                        <h3 class="text-light">
                                            <span class="h4 text-secondary labelDisabled"><b class="residual-product-rapid-test">0</b> Kg</span>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="form-control-wrap">
                                <div class="input-group">
                                    <textarea class="form-control input-notes note-product-rapid-test" cols="3" placeholder="Tambahkan catatan saat penggabungan sisa hasil.." rows="5" type="text"></textarea>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary btn-dim save-notes"><em class="ni ni-check"></em></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3 text-right">
                                <button class="button-reset-sh-rapid-test btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                                <button class="button-reset-sh-rapid-test btn btn-lg btn-dark" type="reset">Reset</button>
                                <button class="button-save-sh-rapid-test btn btn-lg btn-primary" data-type-sh="rapid_test" type="submit">Simpan</button>
                            </div>
                        </div>
                        <div class="tab-pane table-responsive-lg" id="uv">
                            <h4 class="code-label-ultraviolet"><em class="ni ni-scan mr-2"> Y.NMSAB.OK.BLABLABLA </em></h4>
                            <div class="form-group">
                                <label class="form-label" for="default-01">Kode Produk</label>
                                <div class="form-control-wrap">
                                    <input class="form-control code-product-ultraviolet" id="default-01" placeholder="" type="text">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Produk Bahan Baku UV</label>
                                        <div class="form-control-wrap">
                                            <input class="form-control name-product-ultraviolet" id="default-01" placeholder="Cth: 10" type="number">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Ketentuan Karung</label>
                                        <div class="form-control-wrap">
                                            <select class="form-select form-control sack-select-ultraviolet" data-search="on" id="">
                                                <option disabled selected value="- Pilih Berat Karung - ">- Pilih Berat Karung - </option>
                                                <optgroup label="Tanpa Karung"></optgroup>
                                                <option value="0.00">0 Kg</option>
                                                <optgroup label="Bunga Pala / Mace"></optgroup>
                                                <option value="10.04">10,04 Kg</option>
                                                <optgroup label="Nutmeg Fruit"></optgroup>
                                                <option value="10.05">10,05 Kg</option>
                                                <optgroup label="Shell"></optgroup>
                                                <option value="15.00">15 Kg</option>
                                                <optgroup label="Pala"></optgroup>
                                                <option value="25.10">25,1 Kg</option>
                                                <option value="50.20">50,2 Kg</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Berat Bahan Baku UV (Kg)</label>
                                        <div class="form-control-wrap">
                                            <input class="form-control weight-product-ultraviolet" id="default-01" placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Hasil Pembagian</label>
                                        <div class="form-control-wrap">
                                            <div class="input-group">
                                                <input aria-describedby="inputGroup-sizing-default" aria-label="Default" class="form-control deviation-product-ultraviolet" {{-- readonly --}} type="number">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="inputGroup-sizing-default">Karung</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="form-group">
                                <label class="form-label">Sisa Hasil Pembagian <span><em class="icon ni ni-info" data-toggle="tooltip" title="Sisa Hasil akan"></em></span></label>
                                <div class="card card-preview text-light bg-transparent">
                                    <div class="card-inner text-light text-center">
                                        <h3 class="text-light">
                                            <span class="h4 text-secondary labelDisabled"><b class="residual-product-ultraviolet">0</b> Kg</span>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="form-control-wrap">
                                <div class="input-group">
                                    <textarea class="form-control input-notes note-product-ultraviolet" cols="3" placeholder="Tambahkan catatan saat penggabungan sisa hasil.." rows="5" type="text"></textarea>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary btn-dim save-notes"><em class="ni ni-check"></em></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3 text-right">
                                <button class="button-reset-sh-ultraviolet btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                                <button class="button-reset-sh-ultraviolet btn btn-lg btn-dark" type="reset">Reset</button>
                                <button class="button-save-sh-ultraviolet btn btn-lg btn-primary" data-type-sh="ultraviolet" type="submit">Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-sh-view">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Penggabungan Sisa Hasil</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-tabs">

                        <li class="nav-item">
                            <a class="nav-link active all tab-view" data-toggle="tab" href="#rapid-test"></a>
                        </li>

                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane table-responsive-lg active" id="rapid-test">
                            {{-- <h4 class="code-label-rt"><em class="ni ni-scan mr-2"> Y.NMSAB.OK.BLABLABLA </em></h4> --}}
                            <div class="form-group">
                                <label class="form-label" for="default-01">Kode Produk</label>
                                <div class="form-control-wrap">
                                    <input class="form-control code-product-view" readonly placeholder="" type="text">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Produk Bahan Baku UV</label>
                                        <div class="form-control-wrap">
                                            <input class="form-control name-product-view" readonly placeholder="" type="text">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Ketentuan Karung</label>
                                        <div class="form-control-wrap">
                                            <input class="form-control sack-select-view" readonly placeholder="" type="text">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Berat Bahan Baku UV (Kg)</label>
                                        <div class="form-control-wrap">
                                            <input class="form-control weight-product-view" readonly placeholder="Cth: 10" type="number">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="default-01">Hasil Pembagian</label>
                                        <div class="form-control-wrap">
                                            <div class="input-group">
                                                <input aria-describedby="inputGroup-sizing-default" aria-label="Default" class="form-control deviation-product-view" readonly type="number">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="inputGroup-sizing-default">Karung</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="form-group">
                                <label class="form-label">Sisa Hasil Pembagian <span><em class="icon ni ni-info" data-toggle="tooltip" title="Sisa Hasil akan"></em></span></label>
                                <div class="card card-preview text-light bg-transparent">
                                    <div class="card-inner text-light text-center">
                                        <h3 class="text-light">
                                            <span class="h4 text-secondary labelDisabled"><b class="residual-product-view">0</b> Kg</span>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="form-control-wrap">
                                <div class="input-group">
                                    <textarea class="form-control input-notes note-product-view" readonly cols="3" placeholder="Tambahkan catatan saat penggabungan sisa hasil.." rows="5" type="text"></textarea>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary btn-dim save-notes"><em class="ni ni-check"></em></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3 text-right">
                                <button class="button-reset-sh-rapid-test btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Tutup</button>
                            </div>
                        </div>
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
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('lib/js/rowsgroup.datatable.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        window.onload = function() {
            $(".input-scan-sample").focus();
        }

        function disabledForm() {
            $('.code-product-rapid-test').attr('readonly', 'readonly');
            $('.name-product-rapid-test').attr('readonly', 'readonly');
            $('.weight-product-rapid-test').attr('readonly', 'readonly');
            // $('.sack-select-rapid-test').val(null).trigger("change");
            $('.sack-select-rapid-test').attr('readonly', 'readonly');
            $('.deviation-product-rapid-test').attr('readonly', 'readonly');
            // $('.residual-product-rapid-test').html(0);
            $('.note-product-rapid-test').attr('readonly', 'readonly');
            // $('.button-save-sh-rapid-test').removeAttr();
            // $('.button-print-sh-rapid-test').removeAttr();
            $('.code-product-ultraviolet').attr('readonly', 'readonly');
            $('.name-product-ultraviolet').attr('readonly', 'readonly');
            $('.weight-product-ultraviolet').attr('readonly', 'readonly');
            // $('.sack-select-ultraviolet').val(null).trigger("change");
            $('.sack-select-ultraviolet').attr('readonly', 'readonly');
            $('.deviation-product-ultraviolet').attr('readonly', 'readonly');
            // $('.residual-product-ultraviolet').html(0)
            $('.note-product-ultraviolet').attr('readonly', 'readonly');
            // $('.button-save-sh-ultraviolet').removeAttr();
            // $('.button-print-sh-ultraviolet').removeAttr();
        }

        function resetForm() {
            $('.code-product-rapid-test').val('').removeAttr('readonly', 'readonly');
            $('.name-product-rapid-test').val('').removeAttr('readonly', 'readonly');
            $('.weight-product-rapid-test').val('').removeAttr('readonly', 'readonly');
            $('.sack-select-rapid-test').val(0.00).trigger("change");
            $('.sack-select-rapid-test').removeAttr('readonly', 'readonly');
            $('.deviation-product-rapid-test').val('');
            $('.residual-product-rapid-test').html(0);
            $('.note-product-rapid-test').val('').removeAttr('readonly', 'readonly');
            $('.button-save-sh-rapid-test').removeAttr('data-*');
            $('.button-print-sh-rapid-test').removeAttr('data-*');
            $('.code-product-ultraviolet').val('').removeAttr('readonly', 'readonly');
            $('.name-product-ultraviolet').val('').removeAttr('readonly', 'readonly');
            $('.weight-product-ultraviolet').val('').removeAttr('readonly', 'readonly');
            $('.sack-select-ultraviolet').val(0.00).trigger("change");
            $('.sack-select-ultraviolet').removeAttr('readonly', 'readonly');
            $('.deviation-product-ultraviolet').val('');
            $('.residual-product-ultraviolet').html(0)
            $('.note-product-ultraviolet').val('').removeAttr('readonly', 'readonly');
            $('.button-save-sh-ultraviolet').removeAttr('data-*');
            $('.button-print-sh-ultraviolet').removeAttr('data-*');
        }

        function reloadDataSHSample(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('sh-detail-plug-sample', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    resetForm();
                },
                success: function(data) {
                    if (data.code == 1) {
                        if (data.type_product != null) {
                            if (data.type_product == 90) {
                                $('.code-product-rapid-test').val(data.code_product);
                                $('.name-product-rapid-test').val(data.name_product);
                                $('.weight-product-rapid-test').val(data.weight_product);
                                $('.sack-select-rapid-test').val(data.sack_weight_product).trigger('change');
                                $('.deviation-product-rapid-test').val(data.deviation_product);
                                $('.residual-product-rapid-test').html(data.residual_product);
                                $('.note-product-rapid-test').val(data.note_product);
                                $('.button-print-sh-rapid-test').attr('data-id', data.id_plug_sample);
                                $('.button-print-sh-rapid-test').attr('data-id-ultraviolet', data.id_ultraviolet);

                                // Modal View
                                $('.tab-view').html('Rapid Test');
                                $('.code-product-view').val(data.code_product);
                                $('.name-product-view').val(data.name_product);
                                $('.weight-product-view').val(data.weight_product);
                                $('.sack-select-view').val(data.sack_weight_product).trigger('change');
                                $('.deviation-product-view').val(data.deviation_product);
                                $('.residual-product-view').html(data.residual_product);
                                $('.note-product-view').val(data.note_product);
                                $('.button-print-sh-view').attr('data-id', data.id_plug_sample);
                                $('.button-print-sh-view').attr('data-id-ultraviolet', data.id_ultraviolet);
                                disabledForm();
                            } else if (data.type_product == 91) {
                                $('.code-product-ultraviolet').val(data.code_product);
                                $('.name-product-ultraviolet').val(data.name_product);
                                $('.weight-product-ultraviolet').val(data.weight_product);
                                $('.sack-select-ultraviolet').val(data.sack_weight_product).trigger('change');
                                $('.deviation-product-ultraviolet').val(data.deviation_product);
                                $('.residual-product-ultraviolet').html(data.residual_product);
                                $('.note-product-ultraviolet').val(data.note_product);
                                $('.button-print-sh-ultraviolet').attr('data-id', data.id_plug_sample);
                                $('.button-print-sh-ultraviolet').attr('data-id-ultraviolet', data.id_ultraviolet);

                                // Modal View
                                $('.tab-view').html('Ultraviolet');
                                $('.code-product-view').val(data.code_product);
                                $('.name-product-view').val(data.name_product);
                                $('.weight-product-view').val(data.weight_product);
                                $('.sack-select-view').val(data.sack_weight_product).trigger('change');
                                $('.deviation-product-view').val(data.deviation_product);
                                $('.residual-product-view').html(data.residual_product);
                                $('.note-product-view').val(data.note_product);
                                $('.button-print-sh-view').attr('data-id', data.id_plug_sample);
                                $('.button-print-sh-view').attr('data-id-ultraviolet', data.id_ultraviolet);
                                disabledForm();
                            } else {
                                resetForm();
                            }
                        } else {
                            resetForm();
                        }
                    }
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadCountSample(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('count-detail-plug-sample', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-detail-sample').html();
                },
                success: function(data) {
                    $('.count-total-detail-sample').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var id = '{{ $dataSample->id }}';
            reloadCountSample(id);
            reloadDataSHSample(id);
            $(document).on('click', '.button-modal-sh-rapid-uv', function(e) {
                // reloadDataSHSample(id);
            });
            $(document).on('click', '.button-modal-sh-view', function(e) {
                reloadDataSHSample(id);
            });
            var table_sample = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                stateSave: true,
                ajax: '{{ route('all-detail-plug-sample', ['id' => $dataSample->id]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'label',
                        name: 'plug_sample_details.label_sample',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sack_weight',
                        name: 'sack_weight',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_sample',
                        name: 'status_sample',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sample_result',
                        name: 'sample_result',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'save',
                        name: 'save',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'print',
                        name: 'print',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'reset',
                        name: 'reset',
                        orderable: false,
                        searchable: false
                    }
                ],
                rowsGroup: [0]
            });
            $('.table tbody').on('click', '.checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .checker:checked');
                let status_destroy = (all_checked.length > 0);
                $('.button-destroy-sample').prop('disabled', !status_destroy);
            });
            $(document).on('click', '.check-all', function() {
                var checkAll = $('.check-all').prop('checked');
                if (checkAll) {
                    $('.checker').prop('checked', true);
                    $('.button-destroy-sample').removeAttr('disabled', 'disabled');
                } else {
                    $('.checker').prop('checked', false);
                    $('.button-destroy-sample').attr('disabled', 'disabled');
                }
            });
            $(document).on('click', '.button-modal-sh-rapid-uv', function(e) {
                e.preventDefault();
                resetForm();
                // reloadDataSHSample(id);
            });
            $(document).on('change', '.select-status-sample', function(e) {
                e.preventDefault();
                var sack_weight = parseFloat($(this).closest('tr').find('.sack-weight').html()) || 0;
                var sample = parseFloat($(this).val()) || 0;
                calc_sample = sack_weight - sample;
                $(this).closest('tr').find('.result-detail-sample').html(calc_sample);
            });
            $(document).on('click', '.print-detail-sample', function(e) {
                e.preventDefault();
                var sid = $(this).data('id');
                var idv = $(this).data('id-ultraviolet');
                var url_sample = '{{ route('print-finish-sh-detail-plug-sample', ['id' => $dataSample->id, 'data' => ':data', 'sid' => ':sid']) }}';
                url_sample = url_sample.replace(':data', idv);
                url_sample = url_sample.replace(':sid', sid);
                centeredPopup(url_sample, 'myWindow', '1024', '600', 'yes');
                // $('.table').DataTable().ajax.reload(null, false);
                reloadCountSample(id);
                reloadDataSHSample(id);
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
            });
            $(document).on('click', '.save-detail-sample', function(e) {
                e.preventDefault();
                var sid = $(this).data('id');
                var sack_weight = parseFloat($(this).closest('tr').find('.sack-weight').html()) || 0;
                var sample = parseFloat($(this).closest('tr').find('.select-status-sample').val()) || 0;
                var sample_result = parseFloat($(this).closest('tr').find('.result-detail-sample').html()) || 0;
                var url_sample = '{{ route('update-detail-plug-sample', ['id' => $dataSample->id, 'sid' => ':sid']) }}';
                url_sample = url_sample.replace(':sid', sid);
                $.ajax({
                    url: url_sample,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        sack_weight: sack_weight,
                        sample: sample,
                        sample_result: sample_result,
                        id: id,
                        sid: sid,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            // $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSample(id);
                            reloadDataSHSample(id);
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            // $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSample(id);
                            reloadDataSHSample(id);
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.reset-detail-sample', function(e) {
                e.preventDefault();
                var sid = $(this).data('id');
                var url_sample = '{{ route('reset-detail-plug-sample', ['id' => $dataSample->id, 'sid' => ':sid']) }}';
                url_sample = url_sample.replace(':sid', sid);
                Swal.fire({
                    title: 'Delete Row',
                    text: "You won't be able to delete this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_sample,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                sid: sid,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    // $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSample(id);
                                    reloadDataSHSample(id);
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    //error.play();
                                    //clearconsole();
                                } else if (data.code == 1) {
                                    // $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSample(id);
                                    reloadDataSHSample(id);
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
                                //clearconsole();
                            }
                        });
                    }
                })
            });
            $(document).on('click', '.button-destroy-sample', function(e) {
                e.preventDefault();
                var sample = [];
                $('.checker:checked').each(function(e) {
                    sample.push($(this).data('id'));
                });
                var url_destroy_sample = "{{ route('destroy-detail-plug-sample', [':id', ':data']) }}";
                separator = '-';
                var new_sample = sample.join(separator);
                url_destroy_sample = url_destroy_sample.replace(':id', id);
                url_destroy_sample = url_destroy_sample.replace(':data', new_sample);
                Swal.fire({
                    title: 'Delete Row',
                    text: "You won't be able to delete this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_destroy_sample,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                                data: new_sample,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSample(id);
                                    reloadDataSHSample(id);
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                    //error.play();
                                    //clearconsole();
                                } else if (data.code == 1) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSample(id);
                                    reloadDataSHSample(id);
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
                                //clearconsole();
                            }
                        });
                    }
                })

            });
            $('.button-close-modal').on('click', function() {
                resetForm();
            });
            $(document).on('keyup', '.code-product-ultraviolet', function() {
                $(this).val($(this).val().toUpperCase());
                var label_product = $(this).val().toUpperCase();
                $('.code-label-ultraviolet').html(label_product);
            });

            function calcSisaHasilUV() {
                var weight_ultraviolet = parseFloat($('.weight-product-ultraviolet').val()) || 0;
                var sak_select_ultraviolet = parseFloat($('.sack-select-ultraviolet').val()) || 0;
                var deviation_ultraviolet = ~~(weight_ultraviolet / sak_select_ultraviolet);
                var residual_ultraviolet = weight_ultraviolet % sak_select_ultraviolet;
                $('.deviation-product-ultraviolet').val(deviation_ultraviolet.toFixed(2));
                $('.residual-product-ultraviolet').html(residual_ultraviolet.toFixed(2));
            }
            $(document).on('change', '.sack-select-ultraviolet', function() {
                calcSisaHasilUV();
            });
            $(document).on('keyup', '.weight-product-ultraviolet', function() {
                calcSisaHasilUV();
            });
            $(document).on('click', '.button-print-sh-ultraviolet', function(e) {
                e.preventDefault();
                var sid = $(this).data('id');
                var idv = $(this).data('id-ultraviolet');
                var url_sample = '{{ route('print-finish-sh-plug-sample', ['id' => $dataSample->id, 'data' => ':data']) }}';
                url_sample = url_sample.replace(':data', idv);
                centeredPopup(url_sample, 'myWindow', '1024', '600', 'yes');
                // $('.table').DataTable().ajax.reload(null, false);
                reloadCountSample(id);
                reloadDataSHSample(id);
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
            });
            $(document).on('click', '.button-save-sh-ultraviolet', function(e) {
                e.preventDefault();
                var type_label = 'ultraviolet';
                var code_product = $(this).closest('#ultraviolet').find('.code-product-ultraviolet').val().toUpperCase();
                var name_product = $(this).closest('#ultraviolet').find('.name-product-ultraviolet').val();
                var weight_product = parseFloat($(this).closest('#ultraviolet').find('.weight-product-ultraviolet').val()) || 0;
                var sack_weight_product = parseFloat($(this).closest('#ultraviolet').find('.sack-select-ultraviolet').val()) || 0;
                var deviation_sack_product = parseInt($(this).closest('#ultraviolet').find('.deviation-product-ultraviolet').val()) || 0;
                var residual_sack_product = parseFloat($(this).closest('#ultraviolet').find('.residual-product-ultraviolet').html()) || 0;
                var note_product = $(this).closest('#ultraviolet').find('.note-product-ultraviolet').val();
                var url_sample = '{{ route('add-detail-plug-sample', ['id' => $dataSample->id]) }}';
                $.ajax({
                    url: url_sample,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        type_label: type_label,
                        code_product: code_product,
                        name_product: name_product,
                        weight_product: weight_product,
                        sack_weight_product: sack_weight_product,
                        deviation_sack_product: deviation_sack_product,
                        residual_sack_product: residual_sack_product,
                        note_product: note_product,
                        id: id,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSample(id);
                            reloadDataSHSample(id);
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSample(id);
                            reloadDataSHSample(id);
                            reloadDotsNotifications();
                            $('.button-close-modal').trigger('click');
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('keyup', '.code-product-rapid-test', function() {
                $(this).val($(this).val().toUpperCase());
                var label_product = $(this).val().toUpperCase();
                $('.code-label-rt').html(label_product);
            });

            function calcSisaHasilRapidTest() {
                var weight_rt = parseFloat($('.weight-product-rapid-test').val()) || 0;
                var sak_select_rt = parseFloat($('.sack-select-rapid-test').val()) || 0;
                var deviation_rt = ~~(weight_rt / sak_select_rt);
                var residual_rt = weight_rt % sak_select_rt;
                $('.deviation-product-rapid-test').val(deviation_rt.toFixed(2));
                $('.residual-product-rapid-test').html(residual_rt.toFixed(2));
            }
            $(document).on('change', '.sack-select-rapid-test', function() {
                calcSisaHasilRapidTest();

            });
            $(document).on('keyup', '.weight-product-rapid-test', function() {
                calcSisaHasilRapidTest();
            });
            $(document).on('click', '.button-print-sh-rapid-test', function(e) {
                e.preventDefault();
                var sid = $(this).data('id');
                var idv = $(this).data('id-ultraviolet');
                var url_sample = '{{ route('print-finish-sh-plug-sample', ['id' => $dataSample->id, 'data' => ':data']) }}';
                url_sample = url_sample.replace(':data', idv);
                centeredPopup(url_sample, 'myWindow', '1024', '600', 'yes');
                // $('.table').DataTable().ajax.reload(null, false);
                reloadCountSample(id);
                reloadDataSHSample(id);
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
            });
            $(document).on('click', '.button-save-sh-rapid-test', function(e) {
                e.preventDefault();
                var type_label = 'rapid_test';
                var code_product = $(this).closest('#rapid-test').find('.code-product-rapid-test').val().toUpperCase();
                var name_product = $(this).closest('#rapid-test').find('.name-product-rapid-test').val();
                var weight_product = parseFloat($(this).closest('#rapid-test').find('.weight-product-rapid-test').val()) || 0;
                var sack_weight_product = parseFloat($(this).closest('#rapid-test').find('.sack-select-rapid-test').val()) || 0;
                var deviation_sack_product = parseInt($(this).closest('#rapid-test').find('.deviation-product-rapid-test').val()) || 0;
                var residual_sack_product = parseFloat($(this).closest('#rapid-test').find('.residual-product-rapid-test').html()) || 0;
                var note_product = $(this).closest('#rapid-test').find('.note-product-rapid-test').val();
                var url_sample = '{{ route('add-detail-plug-sample', ['id' => $dataSample->id]) }}';
                $.ajax({
                    url: url_sample,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        type_label: type_label,
                        code_product: code_product,
                        name_product: name_product,
                        weight_product: weight_product,
                        sack_weight_product: sack_weight_product,
                        deviation_sack_product: deviation_sack_product,
                        residual_sack_product: residual_sack_product,
                        note_product: note_product,
                        id: id,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSample(id);
                            reloadDataSHSample(id);
                            resetForm();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSample(id);
                            reloadDataSHSample(id);
                            reloadDotsNotifications();
                            $('.button-close-modal').trigger('click');
                            resetForm();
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
                        //clearconsole();
                    }
                });
            });
        });
    </script>
@endsection
