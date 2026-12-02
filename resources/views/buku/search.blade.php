
@extends('layouts.master')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Hasil Pencarian Buku</h2>
            <p class="text-muted mb-0">Hasil berdasarkan kata kunci yang dimasukkan.</p>
        </div>

        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
            Kembali ke Daftar
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('buku.search') }}" method="get"
                  class="row g-2 mb-4">
                <div class="col-md-6 col-lg-4 ms-md-auto">
                    <input type="text" name="kata" class="form-control"
                           placeholder="Cari judul atau penulis..."
                           value="{{ $cari }}">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>

            @if(count($data_buku))
                <div class="alert alert-success">
                    Ditemukan <strong>{{ count($data_buku) }}</strong>
                    data dengan kata kunci: <strong>{{ $cari }}</strong>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Cover</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Harga</th>
                                <th>Tanggal Terbit</th>
                                <th class="text-center" style="min-width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data_buku as $buku)
                                <tr>
                                    <td class="text-center">{{ ++$no }}</td>
                                    <td class="text-center">
                                        @if ($buku->cover)
                                            <img src="{{ asset('storage/' . $buku->cover) }}"
                                                alt="Cover {{ $buku->judul }}"
                                                class="img-thumbnail"
                                                style="width: 60px; height: 80px; object-fit: cover;">
                                        @else
                                            <span class="text-muted">Belum ada</span>
                                        @endif
                                    </td>
                                    <td>{{ $buku->judul }}</td>
                                    <td>{{ $buku->penulis }}</td>
                                    <td class="text-nowrap">
                                        {{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $buku->tgl_terbit->format('d/m/Y') }}
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('buku.edit', $buku->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('buku.destroy', $buku->id) }}"
                                              method="post" class="d-inline"
                                              onsubmit="return confirm('Yakin mau dihapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">
                    <span class="text-muted">
                        Jumlah Buku: <strong>{{ $jumlah_buku }}</strong>
                    </span>

                    <div>{{ $data_buku->links() }}</div>
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    <h5 class="alert-heading">Data tidak ditemukan</h5>
                    Tidak ditemukan buku dengan kata kunci
                    <strong>{{ $cari }}</strong>.
                    <hr>
                    <a href="{{ route('buku.index') }}" class="btn btn-warning">
                        Kembali ke Daftar Buku
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
