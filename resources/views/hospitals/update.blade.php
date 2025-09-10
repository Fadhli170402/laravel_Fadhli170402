@extends('layouts.app')

@section('content')
    <h3>Update Rumah Sakit</h3>
    <form method="POST" action="{{ route('hospitals.update', $hospital->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Rumah Sakit</label>
            <input type="text" name="name" class="form-control" value="{{ $hospital->name }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="address" class="form-control" value="{{ $hospital->address }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $hospital->email }}" required>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telephone" class="form-control" value="{{ $hospital->telephone }}" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('hospitals.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
