@extends('layouts.app')

@section('content')
    <h3>Tambah Rumah Sakit</h3>
    <form method="POST" action="{{ route('hospitals.store') }}">
        @csrf
        <div class="mb-3">
            <label>Nama Rumah Sakit</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="address" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telephone" class="form-control" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('hospitals.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
