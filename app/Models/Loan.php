<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $table = 'loans';
    protected $primaryKey = 'loan_id';

    protected $fillable = [
        'loan_request_id',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'status',
        'bast_admin',
        'admin_id',
    ];

    public function items()
    {
        return $this->hasMany(LoanItem::class, 'loan_id', 'loan_id');
    }

    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class, 'loan_request_id', 'loan_request_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }
}