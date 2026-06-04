<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanRequest extends Model
{
        protected $fillable = [
        'user_id',

        // data peminjam
        'nama_lengkap',
        'email_peminjam',
        'no_identitas',
        'no_hp',
        'jabatan_peminjam',

        // data instansi
        'nama_instansi',
        'jenis_instansi',
        'alamat_instansi',
        'email_instansi',
        'telepon_instansi',

        // detail peminjaman
        'tanggal_pinjam',
        'durasi_peminjaman',
        'jumlah_buku',
        //'category_id',

        // step akhir
        'surat_pengajuan',
        'status',
        'current_step'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        // Menggunakan belongsToMany karena satu pengajuan bisa punya banyak kategori/tema
        return $this->belongsToMany(Category::class, 'category_loan_request');
    }

    public function loan()
    {
        return $this->hasOne(Loan::class);
    }
}
