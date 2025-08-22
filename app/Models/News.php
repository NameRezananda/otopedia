<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = ['title','slug','excerpt','content','cover_path','published_at','is_published'];
    protected $casts = ['published_at' => 'datetime','is_published'=>'boolean'];
}

