<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news'; // tên bảng
    protected $fillable = [
        'title', 'content', 'image_url', 'tag', 'created_at', 'updated_at'
    ];
}
