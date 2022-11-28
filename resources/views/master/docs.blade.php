@extends('layouts.app')

@section('title-page')
    Documentations
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('docs-menu-item')
    active current-page
@endsection
@section('docs-menu-content')
    menu-active
@endsection
@section('docs-menu')
    active
@endsection
@section('docs-menu-item')
    active current-page
@endsection

@section('meta-link')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
    @include('layouts.sidebar')
    <div class="nk-main">
        <div class="nk-wrap">
            @include('layouts.header')
            <div class="nk-content ">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">SOP Sistem Produksi TSI</h3>
                                        <div class="nk-block-des text-soft">
                                        </div>
                                    </div>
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
                                    </div>
                                </div>
                            </div>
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

                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <embed src="{{ asset('lib/images/sop.pdf') }}#toolbar=0&navpanes=0&scrollbar=0" style="height: 100vh" type="application/pdf" width="100%" />
                                                {{-- <div class="entry">
                                                    <h4>Incoming</h4>
                                                    <ul class="list list-sm list-checked">
                                                        <li>Buat label yang sesuai dengan bahan baku, nama supplier dan PO
                                                            yang sama.</li>
                                                        <li>Pembagian masing-masing karung tiap line dengan menjumlahkan
                                                            menjadi 1 dari total
                                                            karung yang dipilih.</li>

                                                    </ul>
                                                    <h4>Transfer Produksi</h4>
                                                    <ul class="list list-sm list-checked">
                                                        <li>Mengisi transfer produksi dengan mengisi berat yang sama dan
                                                            tidak perlu adanya susut,
                                                            dan jika sudah terisi semua kemudian pilih tanpa cracking.</li>
                                                    </ul>
                                                    <h4>Share Line</h4>
                                                    <ul class="list list-sm list-checked">
                                                        <li>Pilih label yang dibuat kemudian mengisi nama team leader,
                                                            anggota, shift dan supervisor
                                                            sesuai dengan dilapangan.</li>
                                                        <li>Tekan Print Report Summary dengan memilih label, shift dan
                                                            supervisor yang sama untuk
                                                            mendapatkan laporan summary dari seluruh line pada shift harian
                                                            tersebut.</li>

                                                    </ul>
                                                    <h4>Sortir</h4>
                                                    <ul class="list list-sm list-checked">
                                                        <li>Masukkan turunan sesuai yang ada pada judul tab finish good
                                                            maupun reject.</li>
                                                        <li>Scan label yang telah dibuat sesuai dengan no karung yang telah
                                                            dibagikan pada tiap line.</li>
                                                        <li>Input berat keranjang SS dan Shell Of Nutmeg menggunakan karung
                                                            apabila keranjang
                                                            tidak dapat menampung satu hasil product.</li>
                                                        <li>Berat keranjang / karung harus tetap ditimbang terlebih dahulu
                                                            untuk mendapatkan berat
                                                            real.</li>
                                                        <li>Hasil yang diserahkan harus hasil akhir dan sudah tidak ada
                                                            penambahan produk</li>
                                                        <li>Tidak diperkenankan untuk menekan tombol delete pada sortir,
                                                            apabila dilakukan maka
                                                            semua produk harus dihapus dan mulai mengisi ulang (karena nanti
                                                            merusak laporan excel
                                                            sortir).</li>
                                                        <li>Jika status sudah UV, maka harus dihapus pada menu UV terlebih
                                                            dahulu.</li>
                                                        <li>Jika status sudah UV (Print), maka harus dihapus pada menu UV di
                                                            tab Tidak Di UV
                                                            terlebih dahulu.</li>
                                                        <li>Tekan Export untuk mendapatkan laporan sortir dari line
                                                            tersebut.</li>
                                                    </ul>
                                                    <h4>Cutting</h4>
                                                    <ul class="list list-sm list-checked">
                                                        <li>Pilih Product yang ingin di cutting pada tombol cari by product.
                                                        </li>
                                                        <li>Urutan pengisian adalah Finish Good, Kemudian Jamur dan terakhir
                                                            adalah berat debu
                                                            ayakan.</li>
                                                        <li>Dan apabila ingin merubah nama untuk masuk di UV, maka tekan tab
                                                            tracing lalu mengisi
                                                            nama product pada kolom yang disediakan.</li>
                                                        <li>Apabila ingin mengubah isian data maka tekan tombol delete pada
                                                            tab tracing kemudian tab
                                                            finish good.</li>
                                                        <li>Jika status sudah UV, maka harus dihapus pada menu UV terlebih
                                                            dahulu.</li>
                                                        <li>Tekan Export untuk mendapatkan laporan cutting.</li>

                                                    </ul>
                                                    <h4>Ultraviolet</h4>
                                                    <ul class="list list-sm list-checked">
                                                        <li>Pada Tab Finish Product, Isi Berat Sak terlebih dahulu, kemudian
                                                            isi berat timbangan lalu
                                                            klik simpan.</li>
                                                        <li>Susut pada product berat Finish Good akan masuk kedalam Tab
                                                            Reject UV sesuai dengan
                                                            masing-masing product.</li>
                                                        <li>Contoh apabila ditemukan product SS pada Product BWP sebesar 1
                                                            kg. Maka tekan tab
                                                            penggabungan untuk mengubah hasil dari tiap product tersebut.
                                                        </li>
                                                        <li>Urutan pengisian adalah Pilih yang tidak di UV, kemudian finish
                                                            good, lalu reject sortir/cutting dan yang terakhir adalah reject
                                                            UV.</li>
                                                        <li>Untuk Finish good yang statusnya tidak lolos maka akan masuk ke
                                                            tab tidak lolos.</li>
                                                        <li>Tekan Print Label pada tiap tab untuk mendapatkan pembagian
                                                            karung yang nantinya diberi
                                                            sticker barcode pada tiap karung.</li>
                                                        <li>Tekan Export untuk mendapatkan laporan UV dari line tersebut.
                                                        </li>
                                                        <li>Jika ingin menghapus penggabungan antar dua produk, maka aksi
                                                            untuk menghapusnya
                                                            berada pada tab penggabungan. Kemudian pilih penggabungan produk
                                                            yang ingin dihapus.</li>
                                                        <li>Pastikan berat yang ditemukan pada produk lain sudah tidak ada
                                                            lagi penambahan (1x).</li>
                                                    </ul>

                                                    <div class="text-center my-5">
                                                        <h4>Best Regards,</h4>
                                                        <br><br><br>
                                                        <h5 style="text-decoration: underline">Sayfuddin</h5>
                                                        <p class="fw-light">Kepala Produksi</p>
                                                    </div>
                                                </div> --}}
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
    </div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script></script>
@endsection
