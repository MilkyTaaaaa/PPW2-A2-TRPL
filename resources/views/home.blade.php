@extends('layouts.master')

@section('title', 'Dashboard | Perpustakaan')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Dashboard</h5>
    </div>

    <div class="card-body">
        <h5>Selamat datang, {{ Auth::user()->name ?? 'Pengguna' }}!</h5>
        <p class="text-muted mb-0">
            Anda berhasil login ke aplikasi Perpustakaan.
        </p>
    </div>
</div>
@endsection