<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnEvidence extends Model
{
    protected $fillable = [
        'return_id',
        'book_id',
        'file',
        'qty_rusak',
        'qty_hilang',
    ];

    public function return()
    {
        return $this->belongsTo(ReturnModel::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
