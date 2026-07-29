<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';

    protected $fillable = ['nama'];

    public function books()
    {
        // Parameter ketiga adalah foreign key di tabel books yang akan kita update nanti
        return $this->hasMany(Book::class, 'category_id', 'category_id');
    }

    public function loanRequests()
    {
        // Relasi many-to-many
        return $this->belongsToMany(LoanRequest::class, 'category_loan_request', 'category_id', 'loan_request_id');
    }
}
