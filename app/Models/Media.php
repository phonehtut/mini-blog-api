<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'source',
        'source_type',
        'alt_text',
    ];
}
