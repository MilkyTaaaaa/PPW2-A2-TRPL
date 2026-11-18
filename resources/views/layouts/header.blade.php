<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('buku.index') }}">
            Perpustakaan
        </a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('buku.index') }}">
                Buku
            </a>

            @if (Auth::check() && Auth::user()->level == 'admin')
                <a class="nav-link" href="{{ route('users.index') }}">
                    User
                </a>
            @endif
        </div>
    </div>
</nav>
