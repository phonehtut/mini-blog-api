<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use NewWaySo\Comments\Traits\HasComments;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory, HasComments;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'featured_image',
        'featured_image_alt_text',
        'tags'
    ];

    protected $casts = [
        'tags' => 'array',
    ];
}
