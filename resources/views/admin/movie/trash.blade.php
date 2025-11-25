@extends('template.app')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status Aktif</th>
                <th>Aksi</th>
            </tr>
            @foreach ($movieTrash as $key => $movie)
                <tr class="text-center">
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $movie['poster']) }}" width="120" alt="">
                    </td>
                    <td>{{ $movie->title }}</td>
                    <td>
                        @if ($movie['actived'] == 1)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="d-flex">
                        <form method="POST" action="{{ route('admin.movies.restore', $movie->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-info ms-2">Kembalikan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.movies.delete_permanent', $movie->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger ms-2">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
@endsection
