<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    use HasFactory;

    protected $fillable = [
        'job_category_id',
        'user_id',
        'title',
        'salary',
        'location',
        'description',
        'experience_required',
        'benefits',
        'industry',
        'quantity',
        'position',
        'posted_at',
        'deadline',
        'status'
    ];

    public function employer() {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function category() {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
