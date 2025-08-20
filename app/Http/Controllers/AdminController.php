<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class AdminController extends Controller
{
    // Chỉ admin mới truy cập được dashboard
    public function index()
    {
        $user = Auth::user();

        if (!$user || $user->level != 1) {
            return redirect()->route('home'); // nếu không phải admin về trang chủ
        }

        return view('admin.dashboard'); // Dashboard tổng quan
    }

    // Trang thống kê bài đăng
    public function show()
    {
        $user = Auth::user();

        if (!$user || $user->level != 1) {
            return redirect()->route('home'); // nếu không phải admin về trang chủ
        }

        $posts = Post::orderBy('created_at', 'desc')->get();
        return view('admin.show', compact('posts'));
    }
}
