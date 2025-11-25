@extends('template.app')

@section('content')
    <div class="container align-items-center w-75 d-block mx-auto my-5 p-4">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Pengguna</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="#">Data</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="#">Edit</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </nav>

        <form method="POST" action="{{ route('admin.users.update', $user['id']) }}" class="card p-4 my-4">
            <h5 class="text-center my-3">Edit Data Staff</h5>
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap :</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ $user['name'] }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Email :</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" value="{{ $user['email'] }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Password :</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary w-100">Edit</button>
        </form>
    </div>
@endsection
