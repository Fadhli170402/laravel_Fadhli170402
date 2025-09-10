@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <h3>Data Pasien</h3>
    <a href="{{ route('patients.create') }}" class="btn btn-success mb-3">+ Tambah Pasien</a>

    <!-- Filter Rumah Sakit -->
    <div class="mb-3">
        <select id="filter_rs" class="form-select w-25">
            <option value="">Semua Rumah Sakit</option>
            @foreach ($hospital as $rs)
                <option value="{{ $rs->id }}" {{ request('hospital_id') == $rs->id ? 'selected' : '' }}>
                    {{ $rs->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Tabel Data -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th>Rumah Sakit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if ($patient->isEmpty())
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-search" style="font-size: 2rem; margin-bottom: 0.5rem;"></i><br>
                        Tidak ada data pasien.
                    </td>
                </tr>
            @endif
            @foreach ($patient as $p)
                <tr id="row-{{ $p->id }}">
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->address }}</td>
                    <td>{{ $p->phone_number }}</td>
                    <td>{{ $p->hospital->name }}</td>
                    <td>
                        <a href="{{ route('patients.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $p->id }}">Hapus</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        // Filter by rumah sakit
        $('#filter_rs').change(function() {
            let rs_id = $(this).val();
            let url = '/patients'; // Pastikan route ini benar

            if (rs_id) {
                url += '?hospital_id=' + rs_id;
            }

            console.log("Redirect ke:", url); // Untuk debug

            window.location = url; // Ini akan reload halaman
        });
        $('.btn-delete').click(function() {
            if (confirm("Yakin hapus Data pasien ini?")) {
                let id = $(this).data('id');
                $.ajax({
                    url: '/patients/' + id,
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
