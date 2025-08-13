<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    
    protected $fillable = [
        'title', 'category', 'description', 'image', 'badge', 'link', 'tags'
    ];

    // Cast tags to array automatically
    protected $casts = [
        'tags' => 'array',
    ];
}


