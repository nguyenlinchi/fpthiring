<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    // Tên bảng
    protected $table = 'applications';

    // Khóa chính
    protected $primaryKey = 'id';

    // Các trường có thể gán mass-assignment
    protected $fillable = [
        'user_id',
        'post_id',
        'first_name',
        'last_name',
        'birth_date',
        'phone',
        'address',
        'position',
        'status',
        'note',
    ];

    // Nếu cần: quan hệ với User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Quan hệ với Post (công việc)
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
