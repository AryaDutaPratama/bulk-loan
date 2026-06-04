<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanPeminjaman extends Model
{
    protected $table = 'pengajuan_peminjaman';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'no_identitas',
        'nama_instansi',
        'alamat',
        'no_hp',
        'category_id',
        'setuju_syarat',
        'surat_pengajuan',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
