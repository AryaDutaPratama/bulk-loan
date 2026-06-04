<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnModel extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'loan_id',
        'returned_at',
    ];

    protected $dates = [
        'returned_at',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function evidences()
    {
        return $this->hasMany(ReturnEvidence::class, 'return_id');
    }
}
