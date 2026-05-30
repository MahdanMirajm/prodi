@extends('layouts.app')

@section('content')

@include('layouts.toastr')

<div class="container-fluid p-0">
    <h1 class="h3 mb-3"><strong>Data Jabatan</strong></h1>

    <center class="mb-3">
        <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-icon-split">
            <i class="fa-solid fa-plus"></i>
            <span class="text">Tambah Jabatan</span>
        </a>
    </center>
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-responsive">
                    <table data-order="[]" id="myTable" class="table display" style="width:100%">
                        <thead>
                            <tr>
                                <th>Nama Jabatan</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tfoot>
                            <tr>
                                <th>Nama Jabatan</th>
                                <th>Actions</th>
                            </tr>
                        </tfoot>
                        
                        <tbody>
                            @foreach($jabatans as $data)
                                <tr>
                                    <td>{{ $data->nama_jabatan }}</td>
                                    <td>
                                        <a href="{{ route('jabatan.edit', $data->id) }}" class="btn btn-warning"><i class="fa-solid fa-pen-to-square"></i></span></a>
                                        <button  type="submit" class="btn btn-danger" onclick="confirmDelete({{ $data->id }})"><i class="fa-solid fa-trash"></i></button>
                                        <form id="delete-form-{{ $data->id }}" action="{{ route('jabatan.destroy', $data->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection