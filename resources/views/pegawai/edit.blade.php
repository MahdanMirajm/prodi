@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <center>
        <h1 class="h3 mb-3">Edit Data Pegawai</h1>
    </center>

    <div class="row justify-content-center">
        <div class="col-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="form-label" for="nama_pegawai">Nama Pegawai</label>
                            <input type="text" class="form-control form-control-lg" name="nama_pegawai" id="nama_pegawai" value="{{ $pegawai->nama_pegawai }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="nip">NIP</label>
                            <input type="text" class="form-control form-control-lg" name="nip" id="nip" value="{{ $pegawai->nip }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="gambar_pegawai">Foto Pegawai</label>
                            <input type="file" class="form-control form-control-lg" name="gambar_pegawai" id="gambar_pegawai">
                            @if($pegawai->gambar_pegawai)
                                <small class="d-block mt-2">Foto saat ini:</small>
                                <img src="{{ asset('gambar_pegawai/' . $pegawai->gambar_pegawai) }}" width="100" height="100" class="rounded mt-1">
                            @endif
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="jabatan_id">Jabatan</label>
                            <select name="jabatan_id" id="jabatan_id" class="form-control form-control-lg" required>
                                <option value="">-- Pilih Jabatan --</option>
                                @foreach($jabatan as $j)
                                    <option value="{{ $j->id }}" {{ $pegawai->jabatan_id == $j->id ? 'selected' : '' }}>
                                        {{ $j->nama_jabatan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-lg btn-success w-100 mb-3">Perbarui</button>
                    </form>
                </div>
            </div>

            <a href="{{ route('pegawai.index')}}" class="btn btn-secondary">
                <i class="align-middle me-2" data-feather="corner-down-left"></i>Kembali
            </a>
        </div>
    </div>
</div>
@endsection
