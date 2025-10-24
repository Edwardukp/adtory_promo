<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 'price', 
        'category', 'rim_size', 'material', 'type', 'pot'
    ];
    protected $casts = [
        'price' => 'integer',
        'pot' => 'integer'
    ];
}
