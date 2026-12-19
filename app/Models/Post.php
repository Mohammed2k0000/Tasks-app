<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'scheduler',
        'status',
        'priority',
        'author',
        'notes',
        'published_at',
    ];

    protected $casts = [
        'scheduler'    => 'datetime',   // changed from 'date'
        'published_at' => 'date',
    ];
}