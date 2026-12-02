
<!DOCTYPE html>
<html>
<head>
    <title>Buku Berhasil Ditambahkan</title>
</head>
<body>
    <h2>Halo {{ $user->name }},</h2>

    <p>Buku baru berhasil ditambahkan ke perpustakaan.</p>

    <p><strong>Judul:</strong> {{ $buku->judul }}</p>
    <p><strong>Penulis:</strong> {{ $buku->penulis }}</p>

    <p>Terima kasih.</p>
</body>
</html>
