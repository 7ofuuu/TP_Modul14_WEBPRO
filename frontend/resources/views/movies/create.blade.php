@extends('layouts.app')
@section('title', 'Tambah Movie')
@section('content')
    <h2>Tambah Movie Baru</h2>>
    <form action="{{ route('movies.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Movie</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                value="{{ old('nama') }}" placeholder="Masukkan nama movie" required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control @error('deskripsi') is-invalid
@enderror" id="deskripsi" name="deskripsi" rows="3"
                placeholder="Masukkan deskripsi movie">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="tanggal_rilis" class="form-label">Tanggal Rilis</label>
            <input type="date" class="form-control @error('tanggal_rilis') is-invalid
@enderror" id="tanggal_rilis"
                name="tanggal_rilis" value="{{ old('tanggal_rilis') }}">
            @error('tanggal_rilis')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="rating" class="form-label">Rating (0-10)</label>
            <input type="number" class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating"
                step="0.1" min="0" max="10" value="{{ old('rating') }}" placeholder="contoh: 8.5">
            @error('rating')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Tambah</button>
            <a href="{{ route('movies.index') }}" class="btn btn-
secondary">Kembali</a>
        </div>
    </form>
@endsection
