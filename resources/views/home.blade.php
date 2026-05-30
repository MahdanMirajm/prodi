@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

@role('admin')
<h1 class="h3 mb-3"><strong>Dashboard</strong> Admin</h1>
@endrole



@role('admin')
<div class="row">
    <div class="col-xl-3 col-md-6 mb-2">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Jumlah Jabatan</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary">
                            <i class="align-middle" data-feather="home"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $jabatan }}</h1>
                <div class="mb-0">
                    <span class="text-muted">Terdaftar pada aplikasi</span>
                </div>
            </div>
        </div>
    </div>

	<div class="col-xl-3 col-md-6 mb-2">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Jumlah Dosen PL</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary">
                            <i class="align-middle" data-feather="box"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $dosen }}</h1>
                <div class="mb-0">
                    <span class="text-muted">Terdaftar pada aplikasi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-2">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Jumlah Admin PL</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary">
                            <i class="align-middle" data-feather="user-check"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $admin }}</h1>
                <div class="mb-0">
                    <span class="text-muted">Terdaftar pada aplikasi</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-2">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title">Jumlah PLP PL</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary">
                            <i class="align-middle" data-feather="users"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3">{{ $plp }}</h1>
                <div class="mb-0">
                    <span class="text-muted">Terdaftar pada aplikasi</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endrole

<div class="row row-cols-1 row-cols-md-12 g-4 mt-4">
  <div class="col">
    <div class="card">
      <img src="{{ asset('dashboard-adminkit/img/photos/class.jpg')}}" class="card-img-top" alt="medical-img">
      <div class="card-footer">
        <small class="text-muted"><span class="card-text">Designed by <a href="https://www.freepik.com/free-vector/empty-classroom-interior-school-college-class_6993851.htm#fromView=search&page=1&position=0&uuid=57323a31-ce9a-4fda-ba9d-60f6c2b24dde&query=class" target="_BLANK">Freepik</a></span></small>
      </div>
    </div>
  </div>
</div>

@endsection