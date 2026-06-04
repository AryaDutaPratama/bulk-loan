<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanRequestItem extends Model
{
    protected $fillable = [
        'loan_request_id',
        'book_id',
        'qty'
    ];

    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
