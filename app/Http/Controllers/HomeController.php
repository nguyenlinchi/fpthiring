<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Lấy job mới nhất, còn hạn (status = open)
        $jobs = Post::where('status', 'open')
                    ->orderBy('created_at', 'desc')
                    ->take(8) // chỉ lấy 8 job hiển thị trang home
                    ->get();

        // Trả dữ liệu ra view home
        return view('home', [
            'user' => Auth::user(),
            'jobs' => $jobs
        ]);
    }
}
