@extends('layouts.app')

@section('content')
    <h3>Tambah Pasien</h3>
    <form method="POST" action="{{ route('patients.update', $patient->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Pasien</label>
            <input type="text" name="name" class="form-control" value="{{ $patient->name }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="address" class="form-control" value="{{ $patient->address }}" required>
        </div>
        <div class="mb-3">
            <label>No Telepon</label>
            <input type="text" name="phone_number" class="form-control" value="{{ $patient->phone_number }}" required>
        </div>
        <div class="mb-3">
            <label>Rumah Sakit</label>
            <select name="hospital_id" class="form-select" required>
                <option value="">Pilih Rumah Sakit</option>
                @foreach ($hospital as $rs)
                    <option value="{{ $rs->id }}" {{ $patient->hospital_id == $rs->id ? 'selected' : '' }}>
                        {{ $rs->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
