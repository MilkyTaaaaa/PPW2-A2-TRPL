
@extends('layouts.master')

@section('content')
    <h2 class="mb-4">Edit User</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                           class="form-control"
                           placeholder="Kosongkan jika tidak diubah">
                </div>

                <div class="form-group">
                    <label>Level</label>
                    <select name="level" class="form-control" required>
                        <option value="user"
                            {{ old('level', $user->level) == 'user' ? 'selected' : '' }}>
                            User
                        </option>
                        <option value="admin"
                            {{ old('level', $user->level) == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Perbarui
                </button>

                <a href="{{ route('users.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
@endsection
