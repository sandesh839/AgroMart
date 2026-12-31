<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'heading',
        'description',
        'image',
        'button_text',
        'button_link',
        'status'
    ];
}
