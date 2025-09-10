@extends('layouts.app')

@section('content')
    <h3>Data Rumah Sakit</h3>
    <a href="{{ route('hospitals.create') }}" class="btn btn-success mb-3">+ Tambah Rumah Sakit</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $rs)
                <tr id="row-{{ $rs->id }}">
                    <td>{{ $rs->name }}</td>
                    <td>{{ $rs->address }}</td>
                    <td>{{ $rs->email }}</td>
                    <td>{{ $rs->telephone }}</td>
                    <td>
                        <a href="{{ route('hospitals.edit', $rs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $rs->id }}">Hapus</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        $('.btn-delete').click(function() {
            if (confirm("Yakin hapus rumah sakit ini?")) {
                let id = $(this).data('id');
                $.ajax({
                    url: '/hospitals/' + id,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#row-' + id).remove();
                        } else {
                            alert("Gagal menghapus data");
                        }
                    },
                    error: function() {
                        alert("Terjadi kesalahan server");
                    }
                });
            }
        });
    </script>
@endsection
