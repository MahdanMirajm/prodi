@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <center>
        <h1 class="h3 mb-3">Edit Data User</h1>
    </center>

    <div class="row justify-content-center">
        <div class="col-6">
            <div class="card">
            <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label class="form-label" for="name">Nama</label>
                            <input type="text" class="form-control form-control-lg" name="name" id="name" value="{{ $user->name }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control form-control-lg" name="email" id="email" value="{{ $user->email }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" class="form-control form-control-lg" name="password" id="password">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label" for="role">Role</label>
                            <select class="form-control form-control-lg" name="role" id="role" required>
                                @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $user->roles->pluck('name')->contains($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-lg btn-success w-100 mb-3">Perbarui</button>
                    </form>
                </div>
            </div>

            <a href="{{ route('users.index')}}" class="btn btn-secondary"><i class="align-middle me-2" data-feather="corner-down-left"></i>Kembali</a>
        </div>
    </div>

</div>
@endsection