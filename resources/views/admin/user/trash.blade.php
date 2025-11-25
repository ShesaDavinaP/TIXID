@extends('template.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h5 class="mt-3">Data Pengguna (Admin & Staff)</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ($userTrash as $key => $user)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $user['name'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td>
                        @if ($user['role'] == 'admin')
                            <span class="badge badge-primary">{{ $user['role'] }}</span>
                        @else
                            <span class="badge badge-success">{{ $user['role'] }}</span>
                        @endif
                    </td>
                    <td class="d-flex">
                        <form method="POST" action="{{ route('admin.users.restore', $user->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-info ms-2">Kembalikan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.delete_permanent', $user->id) }}">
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
