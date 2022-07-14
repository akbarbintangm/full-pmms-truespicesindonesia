@extends('layouts.app')
@section('content')
<form action="{{ route('update-bahan-baku', ['id'=>$data->id]) }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
    @csrf
    <div class="form-group row">
        <div class="col-xl-6">
            {{-- <div class="form-group"> --}}
            <label class="form-label" for="default-06">No. Bahan Baku</label>
            <div class="form-control-wrap ">
                <input type="text" class="form-control" required id="inPO" value="{{ $data->id }}"
                    disabled>
            </div>
            {{-- </div> --}}
        </div>
        <div class="col-xl-6">
            {{-- <div class="form-group"> --}}
            <label class="form-label" for="default-06">Kode Bahan Baku</label>
            <div class="form-control-wrap ">
                <input name="kode_bahan_baku" type="text" class="form-control" required placeholder="Cth: CL" value="{{ $data->kode_bahan_baku }}">
            </div>
            {{-- </div> --}}
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="default-06">Nama Bahan Baku</label>
        <div class="form-control-wrap ">
            <input name="nama_bahan_baku" type="text" class="form-control" required placeholder="Cth: Cloves" value="{{ $data->nama_bahan_baku }}">
        </div>
    </div>
    <div class="form-group text-right mt-3">
        <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
    </div>
</form>
@endsection
