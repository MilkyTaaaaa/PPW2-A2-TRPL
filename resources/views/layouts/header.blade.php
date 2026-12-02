
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('buku.index') }}">
            Perpustakaan
        </a>

        @if (Auth::check() && !request()->routeIs('login', 'register'))
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('buku.index') }}">
                    Buku
                </a>

                @if (Auth::user()->level == 'admin')
                    <a class="nav-link" href="{{ route('users.index') }}">
                        User
                    </a>

                    @php
                        $jumlahNotifikasi = Auth::user()->unreadNotifications()->count();
                    @endphp

                    <form action="{{ route('notifications.read-all') }}" method="POST" class="d-flex align-items-center">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light ml-2">
                            Tandai Semua Dibaca
                            @if ($jumlahNotifikasi > 0)
                                <span class="badge badge-danger">
                                    {{ $jumlahNotifikasi }}
                                </span>
                            @endif
                        </button>
                    </form>
                @endif
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>
        @endif
    </div>
</nav>
