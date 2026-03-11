<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'transaction_id',
        'payment_method',
        'amount_paid',
        'change_amount',
        'paid_at'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
