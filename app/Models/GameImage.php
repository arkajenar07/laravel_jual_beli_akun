<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameImage extends Model
{
    protected $fillable = [
        'game_account_id',
        'image',
        'is_primary'
    ];

    protected $table = 'game_images';

    //relasionship
    public function game_account()
    {
        return $this->belongsTo(GameAccount::class);
    }
}
