<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'email',
        'password',
        'no_identitas',
        'instansi',
        'no_hp',
        'alamat'
    ];

    protected $hidden = [
        'password',
    ];

    public function loanRequests()
    {
        // Karena Primary Key User sudah berubah, pastikan relasi ini tetap jalan.
        // Laravel biasanya otomatis mendeteksi, tapi jika nanti ada kendala, 
        // kita bisa tambahkan user_id di parameter kedua hasMany.
        return $this->hasMany(LoanRequest::class, 'user_id', 'user_id');
    }
}