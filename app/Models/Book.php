<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Book extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'category_id',
        'jumlah_total',
        'jumlah_dipinjam',
    ];



    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
