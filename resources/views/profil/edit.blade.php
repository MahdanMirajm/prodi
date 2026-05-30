@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <h1 class="h3 d-inline align-middle"><strong>Edit Profil Pengguna</strong></h1>
    </div>

    <div class="row">
        <form action="{{ route('profil.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="col-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Profil Pengguna</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="form-label" for="name">Nama</label>
                            <input type="text" class="form-control form-control-lg" name="name" id="name" value="{{ $user->name }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control form-control-lg" name="email" id="email" value="{{ $user->email }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label" for="password">Password <span class="text-muted">(Kosongkan Bila Tidak Diperbarui)</span></label>
                            <input type="password" class="form-control form-control-lg" name="password" id="password">
                        </div>

                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-lg btn-success w-100 mb-3">Perbarui</button>
        </form>
    </div>

</div>
@endsection