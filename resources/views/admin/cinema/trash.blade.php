@extends('template.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h5 class="mt-3">Data Bioskop</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            @foreach ($cinemaTrash as $key => $cinema)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $cinema['name'] }}</td>
                    <td>{{ $cinema['location'] }}</td>
                    </td>
                    <td class="d-flex">
                        <form method="POST" action="{{ route('admin.cinemas.restore', $cinema->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-info ms-2">Kembalikan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.cinemas.delete_permanent', $cinema->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger ms-2">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
