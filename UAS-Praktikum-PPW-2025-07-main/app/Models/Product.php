<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'file_url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];
}
