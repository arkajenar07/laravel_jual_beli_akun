<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaction extends Model
{
    protected $table = 'detail_transactions';

    protected $fillable = [
        'id',
        'game_account_id',
        'transaction_id',
        'price'
    ];

    //relasionship
    public function game_account()
    {
        return $this->belongsTo(GameAccount::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
