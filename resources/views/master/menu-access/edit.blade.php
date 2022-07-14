@extends('layouts.app')
@section('content')
<form action="{{ route('update-menu-access', ['id' => $data->id]) }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label class="form-label" for="default-06">Nama User Role</label>
        <div class="form-control-wrap ">
            <input name="role" type="text" class="form-control" required placeholder="Cth: Kadek" value="{{ $data->role }}">
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="default-07">Menu Akses</label>
        <div class="form-control-wrap">
            <select name="list_menu" class="form-select form-control form-control-lg" data-search="on" multiple>
                <option value="option_select0" disabled>- Pilih Menu -</option>
                <optgroup>Incoming</optgroup>
                <option value="option_select1">Kedatangan Bahan Baku</option>
                <optgroup>Produksi</optgroup>
                <option value="option_select2">Transfer Produksi</option>
                <option value="option_select2">Cracking</option>
            </select>
        </div>
    </div>
    <div class="form-group text-right mt-3">
        <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
    </div>
</form>
@endsection
