<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'principal',
        'interest_rate',
        'start_date',
        'status',
        'purpose',
    ];

    /**
     * Get the member that owns the loan.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the repayments for the loan.
     */
    public function repayments()
    {
        return $this->hasMany(Repayment::class);
    }
}
