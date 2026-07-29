<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'book_id';

    protected $fillable = [
        'judul',
        'penulis',
        'category_id',
        'jumlah_total',
        'jumlah_dipinjam',
    ];

    public function category()
    {
        // Parameter: (Model, foreign_key_di_buku, owner_key_di_kategori)
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}