<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $fillable = [
        "name",
        "price",
        "is_available",
        "description"
    ];

    protected $casts = [
        "created_at" => 'datetime',
        "updated_at" => 'datetime',
    ];
}
