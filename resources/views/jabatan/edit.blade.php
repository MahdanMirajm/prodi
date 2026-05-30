@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <center>
        <h1 class="h3 mb-3">Edit Data Jabatan</h1>
    </center>

    <div class="row justify-content-center">
        <div class="col-6">
            <div class="card">
            <div class="card-body">
                    <form action="{{ route('jabatan.update', $jabatan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label class="form-label" for="nama_jabatan">Nama Jabatan</label>
                            <input type="text" class="form-control form-control-lg" name="nama_jabatan" id="nama_jabatan" value="{{ $jabatan->nama_jabatan }}" required>
                        </div>

                        <button type="submit" class="btn btn-lg btn-success w-100 mb-3">Perbarui</button>
                    </form>
                </div>
            </div>

            <a href="{{ route('jabatan.index')}}" class="btn btn-secondary"><i class="align-middle me-2" data-feather="corner-down-left"></i>Kembali</a>
        </div>
    </div>

</div>
@endsection