@extends('layouts.app')
@section('content')
<form action="{{ route('tambah-supplier') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
    @csrf
    <div class="form-group row">
        <div class="col-xl-6">
            {{-- <div class="form-group"> --}}
            <label class="form-label" for="default-06">No. Supplier</label>
            <div class="form-control-wrap ">
                <input type="text" class="form-control" required id="inPO" value="@if($lastID->id != NULL) {{ $lastID->id + 1 }} @else {{ __('1') }} @endif"
                    disabled>
            </div>
            {{-- </div> --}}
        </div>
        <div class="col-xl-6">
            {{-- <div class="form-group"> --}}
            <label class="form-label" for="default-06">Kode Supplier</label>
            <div class="form-control-wrap ">
                <input name="kode_supplier" type="text" class="form-control" required placeholder="Cth: KDK">
            </div>
            {{-- </div> --}}
        </div>
    </div>

    <div class="form-group">
        <label class="form-label" for="default-06">Nama Supplier</label>
        <div class="form-control-wrap ">
            <input name="nama_supplier" type="text" class="form-control" required placeholder="Cth: Kadek">
        </div>
    </div>
    <div class="form-group text-right mt-3">
        <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
    </div>
</form>
@endsection
