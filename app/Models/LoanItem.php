<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanItem extends Model
{
    protected $table = 'loan_items';
    protected $primaryKey = 'loan_item_id';

    protected $fillable = [
        'loan_id',
        'book_id',
        'qty',
        'qty_baik',
        'qty_rusak',
        'qty_hilang'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class, 'loan_id', 'loan_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }
}