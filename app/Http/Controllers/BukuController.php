<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Mail\BookAddedMail;
use Illuminate\Support\Facades\Mail;
use App\Notifications\NewBookNotification;
use App\Models\User;

class BukuController extends Controller
{
    public function index()
    {
        $batas = 5;
        $jumlah_buku = Buku::count();
        $data_buku = Buku::orderBy('id', 'desc')->paginate($batas);
        $no = $batas * ($data_buku->currentPage() - 1);

        return view('buku.index', compact('data_buku', 'no', 'jumlah_buku'));
    }

    public function search(Request $request)
    {
        $batas = 5;
        $cari = $request->kata;
        $data_buku = Buku::where('judul', 'like', '%' . $cari . '%')
            ->orwhere('penulis', 'like', '%' . $cari . '%')
            ->paginate($batas)
            ->withQueryString();
        $jumlah_buku = $data_buku->count();
        $no = $batas * ($data_buku->currentPage() - 1);

        return view('buku.search', compact('jumlah_buku', 'data_buku', 'no', 'cari'));
    }

    public function create()
    {
        return view('buku.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'      => 'required|string|max:255',
            'penulis'    => 'required|string|max:30',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'cover'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('covers', 'public');
        }

        // Simpan data buku
        $buku = Buku::create($validated);

        // Kirim email kepada pengguna yang menambahkan buku
        $user = $request->user();

        Mail::to($user->email)->queue(
            new BookAddedMail($buku, $user)
        );

        // Kirim notifikasi ke Admin
        $admin = User::where('level', 'admin')->first();

        if ($admin) {
            $admin->notify(
                (new NewBookNotification($buku, $user))
                    ->delay(now()->addSeconds(15)) // Menunda pengiriman notifikasi selama 5 detik
            );
        }

        return redirect('/buku')->with('pesan',
            'Data Buku Berhasil di Simpan');
    }


    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul'      => 'required|string|max:255',
            'penulis'    => 'required|string|max:30',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'cover'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $buku = Buku::findOrFail($id);

        $coverLama = null;

        // Jika ada cover baru yang diunggah
        if ($request->hasFile('cover')) {
            $coverLama = $buku->cover;

            $validated['cover'] = $request->file('cover')
                ->store('covers', 'public');
        }

        $buku->update($validated);

        // Hapus cover lama setelah cover baru tersimpan
        if ($coverLama) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect('/buku')
            ->with('pesan', 'Data Buku Berhasil di Update');
    }
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus file cover jika tersedia
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect('/buku')
            ->with('pesan', 'Data Buku Berhasil di Hapus');
    }
}
