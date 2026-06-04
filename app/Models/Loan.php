<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'loan_request_id',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'status',
        'bast_admin',
        'approved_by',
    ];

    public function items()
    {
        return $this->hasMany(LoanItem::class);
    }

    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class, 'loan_request_id');
    }
}
