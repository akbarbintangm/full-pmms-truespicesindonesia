@extends('layouts.app')
@section('content')
<form action="{{ route('tambah-user') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
    @csrf
    <div class="form-group row">
        <div class="col-xl-6">
            {{-- <div class="form-group"> --}}
                <label class="form-label" for="default-06">No. User</label>
                <div class="form-control-wrap ">
                    <input type="text" class="form-control" required id="inPO"
                    value="{{ $lastID->id + 1 }}" disabled>
                </div>
                {{-- </div> --}}
            </div>
            <div class="col-xl-6">
                <label class="form-label" for="email-address">Role</label>
                <div class="form-control-wrap">
                    <div class="form-control-select">
                        <select name="role" class="form-control js-select2" id="role_user" data-search="on">
                        <option value="default_option" disabled>- Pilih Role -</option>
                        <option value="CL">Supervisor</option>
                        <option value="NMAB">Super Admin</option>
                        <option value="MCF">Finance</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="default-06">Nama User</label>
        <div class="form-control-wrap ">
            <input name="name" id="name_user" type="text" class="form-control" required
            placeholder="Cth: Kadek">
        </div>
    </div>
    <div class="form-group row">
        <div class="col-xl-6">
            <label class="form-label" for="default-06">Email</label>
            <div class="form-control-wrap ">
                <input name="email" id="email_user" type="email" class="form-control" required
                placeholder="Cth: enricoreky@gmail.com">
            </div>
        </div>
        <div class="col-xl-6">
            <label class="form-label" for="default-06">No. Telpon</label>
            <div class="form-control-wrap ">
                <input name="phone" id="phone_user" type="text" class="form-control" required
                placeholder="Cth: 08974879215">
            </div>
        </div>
    </div>
    <div class="form-group text-right mt-3">
        <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
    </div>
</form>
@endsection
