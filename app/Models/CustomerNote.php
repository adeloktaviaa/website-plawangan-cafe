<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerNote extends Model
{
    protected $fillable = [
        'transaction_id',
        'note'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
