<?php
namespace App\Http\Controllers;

use App\Models\Post;

use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function show($id)
    {
        // Lấy ra job theo id
        $job = Post::findOrFail($id);
        $job = Post::with(['comments.user.application'])->findOrFail($id);


        // Truyền sang view
        return view('show', compact('job'));
        
    }
}