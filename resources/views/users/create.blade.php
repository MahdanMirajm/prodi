@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <center>
        <h1 class="h3 mb-3">Tambah Data User</h1>
    </center>

    <div class="row justify-content-center">
        <div class="col-6">
            <div class="card">        
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label class="form-label" for="name">Nama</label>
                            <input type="text" class="form-control form-control-lg" name="name" id="name" placeholder="Masukkan Nama" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control form-control-lg" name="email" id="email" placeholder="Masukkan Email" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="Masukkan Password Baru" required>
                        </div>

                        <!-- <div class="form-group mb-3">
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                            <input type="password" class="form-control form-control-lg" name="password_confirmation" id="password_confirmation" required>
                        </div> -->

                        <div class="form-group mb-3">
                            <label class="form-label" for="role">Role</label>
                            <select class="form-control form-control-lg" name="role" id="role" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-lg btn-success w-100 mb-3">Simpan</button>
                    </form>
                </div>
            </div>
            
            <a href="{{ route('users.index')}}" class="btn btn-secondary"><i class="align-middle me-2" data-feather="corner-down-left"></i>Kembali</a>
        </div>
    </div>

</div>
@endsection