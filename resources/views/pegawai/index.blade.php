@extends('layouts.app')

@section('content')

@include('layouts.toastr')

<div class="container-fluid p-0">
    <h1 class="h3 mb-3"><strong>Data Pegawai</strong></h1>

    <center class="mb-3">
        <a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-icon-split">
            <i class="fa-solid fa-plus"></i>
            <span class="text">Tambah Pegawai</span>
        </a>
    </center>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-responsive">
                    <table data-order="[]" id="myTable" class="table display" style="width:100%">
                        <thead>
                            <tr>
                                <th>Nama Pegawai</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th>Foto</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tfoot>
                            <tr>
                                <th>Nama Pegawai</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th>Foto</th>
                                <th>Actions</th>
                            </tr>
                        </tfoot>
                        
                        <tbody>
                            @foreach($pegawai as $data)
                                <tr>
                                    <td>{{ $data->nama_pegawai }}</td>
                                    <td>{{ $data->nip }}</td>
                                    <td>{{ $data->jabatan->nama_jabatan ?? '-' }}</td>
                                    <td>
                                        <img src="{{ asset('gambar_pegawai/' . $data->gambar_pegawai) }}" width="50" height="50" class="rounded-circle" alt="Foto Pegawai">
                                    </td>
                                    <td>
                                        <a href="{{ route('pegawai.edit', $data->id) }}" class="btn btn-warning">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $data->id }})">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $data->id }}" action="{{ route('pegawai.destroy', $data->id) }}" method="POST" style="display: none;">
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
            title: 'Yakin ingin menghapus?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>

@endsection
