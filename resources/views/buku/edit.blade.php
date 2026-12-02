
@extends('layouts.master')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Buku</h2>
        <p class="text-muted mb-0">Perbarui informasi buku yang dipilih.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali input berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="post"
                action="{{ route('buku.update', $buku->id) }}"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Buku</label>
                    <input type="text" id="judul" name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $buku->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="penulis" class="form-label fw-semibold">Penulis</label>
                    <input type="text" id="penulis" name="penulis"
                           class="form-control @error('penulis') is-invalid @enderror"
                           value="{{ old('penulis', $buku->penulis) }}" required>
                    @error('penulis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga"
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga', $buku->harga) }}" min="0" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="tgl_terbit" class="form-label fw-semibold">
                        Tanggal Terbit
                    </label>
                    <input type="date" id="tgl_terbit" name="tgl_terbit"
                           class="form-control @error('tgl_terbit') is-invalid @enderror"
                           value="{{ old('tgl_terbit', $buku->tgl_terbit->format('Y-m-d')) }}"
                           required>
                    @error('tgl_terbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Cover Buku Saat Ini
                    </label>

                    @if ($buku->cover)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $buku->cover) }}"
                                alt="Cover {{ $buku->judul }}"
                                class="img-thumbnail"
                                style="width: 120px; height: 160px; object-fit: cover;">
                        </div>
                    @else
                        <p class="text-muted">
                            Belum ada cover buku.
                        </p>
                    @endif

                    <label for="cover" class="form-label fw-semibold">
                        Ganti Cover Buku
                    </label>

                    <input type="file"
                        id="cover"
                        name="cover"
                        accept=".jpg,.jpeg,.png"
                        class="form-control @error('cover') is-invalid @enderror">

                    @error('cover')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="form-text text-muted">
                        Kosongkan jika tidak ingin mengganti cover.
                        Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('buku.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
