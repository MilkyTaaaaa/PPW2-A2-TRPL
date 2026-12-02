
@component('mail::message')
# Halo {{ $user->name }}!

Terima kasih telah mendaftar di **{{ config('app.name') }}** menggunakan akun Google.

Sekarang Anda dapat menggunakan aplikasi Perpustakaan untuk mengakses koleksi buku.

@component('mail::button', ['url' => url('/buku')])
Lihat Koleksi Buku
@endcomponent

Selamat menggunakan layanan kami.

Salam,

**Tim Perpustakaan**
@endcomponent
