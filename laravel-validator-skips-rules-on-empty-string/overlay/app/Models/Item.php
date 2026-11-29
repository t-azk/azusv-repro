<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'quantity', 'start_date', 'memo'];

    protected $casts = ['quantity' => 'integer'];
}
