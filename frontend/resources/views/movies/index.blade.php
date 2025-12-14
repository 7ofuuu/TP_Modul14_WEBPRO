@extends('layouts.app')
@section('title', 'Daftar Movie')
@section('content')
    <h2>Movie List</h2>
    <div class="mb-3">
        <a href="{{ route('movies.create') }}" class="btn btn-primary">Tambah</a>
    </div>
    <h5 class="mt-4">Daftar Movie</h5>
    @if (isset($error))
        <div class="alert alert-warning">
            {{ $error }}
        </div>
    @endif
    @if (count($movies) > 0)
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr class="text-center">
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Rilis</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($movies as $movie)
                        <tr>
                            <td><strong>{{ $movie['nama'] }}</strong></td>
                            <td>{{ Str::limit($movie['deskripsi'] ?? '-', 60) }}</td>
                            <td class="text-center">
                                @if ($movie['tanggal_rilis'])
                                    {{ date('d M Y', strtotime($movie['tanggal_rilis'])) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($movie['rating'])
                                    <span class="badge bg-success">{{ number_format($movie['rating'], 1) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('movies.edit', $movie['id']) }}" class="btn btn-warning btn-sm text-white">Edit</a>
                                <form action="{{ route('movies.destroy', $movie['id']) }}" method="POST"
                                    class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">Belum ada movie.</p>
    @endif
@endsection
@push('scripts')
    <script>
        // Confirmation for delete
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                if (confirm('Yakin ingin menghapus movie ini?')) {
                    form.submit();
                }
            });
        });
    </script>
@endpush
