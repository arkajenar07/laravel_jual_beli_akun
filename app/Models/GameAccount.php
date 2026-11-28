<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameAccount extends Model
{
    protected $fillable = [
        'email',
        'password',
        'additional_info',
        'price',
        'available',
        'game_type'
    ];

    protected $table = 'game_accounts';
}
