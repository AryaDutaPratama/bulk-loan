<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nama'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // TAMBAHKAN INI
    public function loanRequests()
    {
        return $this->belongsToMany(LoanRequest::class, 'category_loan_request');
    }
}

