<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FridayImam extends Model
{
    protected $fillable = [
        'imam_name',
        'date',
        'topic',
    ];
}
