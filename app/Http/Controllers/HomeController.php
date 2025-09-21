<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Lấy danh mục ngành nếu có
        $industries = class_exists(JobCategory::class) 
            ? JobCategory::pluck('name','id') 
            : [];

        // Lấy danh sách location
        $locations = Post::whereNotNull('location')
                         ->pluck('location')
                         ->unique()
                         ->values();

        // Query job còn hạn (status = open)
        $query = Post::query()->where('status', 'open');

        // Lọc theo form
        if ($request->filled('job_category_id')) {
            $query->where('job_category_id', $request->job_category_id);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        $jobs = $query->orderBy('created_at', 'desc')
                      ->take(8) // chỉ hiển thị 8 job trên Home
                      ->get();

        return view('home', compact('jobs', 'industries', 'locations'));
    }
}
