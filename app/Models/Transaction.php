<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'total_price',
        'payment_status',
        'payment_url',
        'payment_reference',
        'paid_at',
        'expired_at'
    ];

    protected $table = 'transactions';

    //relasionship
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
