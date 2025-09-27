<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customers extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'password',
        'status',
        'notes',
        'meta'
    ];

    protected $casts = [
        'meta' => 'array', // JSON ↔ PHP array
    ];
}
