<?php

/*
| File ini sengaja diubah ke Bahasa Indonesia (sesuai petunjuk modul: ubah
| validation.php pada folder lang/en). Locale aplikasi tetap "en".
*/

return [
    'accepted'    => ':attribute harus diterima.',
    'array'       => ':attribute harus berupa array.',
    'boolean'     => ':attribute harus bernilai benar atau salah.',
    'confirmed'   => 'Konfirmasi :attribute tidak cocok.',
    'date'        => ':attribute bukan tanggal yang valid.',
    'date_format' => ':attribute tidak sesuai format :format.',
    'digits'      => ':attribute harus terdiri dari :digits digit.',
    'email'       => ':attribute harus berupa alamat email yang valid.',
    'exists'      => ':attribute yang dipilih tidak valid.',
    'integer'     => ':attribute harus berupa bilangan bulat.',
    'numeric'     => ':attribute harus berupa angka.',
    'regex'       => 'Format :attribute tidak valid.',
    'required'    => ':attribute wajib diisi.',
    'same'        => ':attribute dan :other harus sama.',
    'string'      => ':attribute harus berupa teks.',
    'unique'      => ':attribute sudah digunakan.',
    'url'         => 'Format :attribute tidak valid.',

    'between' => [
        'numeric' => ':attribute harus antara :min dan :max.',
        'string'  => ':attribute harus antara :min dan :max karakter.',
    ],
    'max' => [
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'string'  => ':attribute maksimal :max karakter.',
        'array'   => ':attribute maksimal :max item.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string'  => ':attribute minimal :min karakter.',
        'array'   => ':attribute minimal :min item.',
    ],
    'size' => [
        'numeric' => ':attribute harus berukuran :size.',
        'string'  => ':attribute harus :size karakter.',
        'array'   => ':attribute harus berisi :size item.',
    ],

    'custom' => [],

    // Nama field agar pesan lebih enak dibaca
    'attributes' => [
        'judul'      => 'Judul buku',
        'penulis'    => 'Penulis',
        'harga'      => 'Harga',
        'tgl_terbit' => 'Tanggal terbit',
        'kata'       => 'Kata pencarian',
    ],
];
