<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameCategory extends Model
{
    protected $fillable = [
        'name',
        'slug'
    ];

    protected $table = 'game_categories';
}
