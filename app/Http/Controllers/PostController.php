<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\JobCategory;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{

    public function adminIndex()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(6);
        return view('admin.posts.index', compact('posts'));
    }
    // Hiển thị form đăng bài
    public function create()
    {
        $categories = JobCategory::all();
        return view('posts.create', compact('categories'));
    }

    // Lưu bài đăng vào DB
    public function store(Request $request)
    {
        $request->validate([
            'job_category_id'     => 'required|exists:job_categories,id',
            'title'               => 'required|max:255',
            'salary'              => 'nullable|numeric',
            'location'            => 'required|max:255',
            'description'         => 'required',
            'experience_required' => 'nullable|max:255',
            'benefits'            => 'nullable',
            'industry'            => 'nullable|max:255',
            'quantity'            => 'required|integer|min:1',
            'position'            => 'required|max:255',
            'deadline'            => 'required|date|after:today',
            'status'              => 'required|in:open,closed',
        ]);

        Post::create([
            'job_category_id'     => $request->job_category_id,
            'user_id'         => Auth::id(), // nhà tuyển dụng đang đăng nhập
            'title'               => $request->title,
            'salary'              => $request->salary,
            'location'            => $request->location,
            'description'         => $request->description,
            'experience_required' => $request->experience_required,
            'benefits'            => $request->benefits,
            'industry'            => $request->industry,
            'quantity'            => $request->quantity,
            'position'            => $request->position,
            'posted_at'           => now(),
            'deadline'            => $request->deadline,
            'status'              => $request->status,
        ]);

        return redirect()->route('post.create')->with('success', 'Đăng bài tuyển dụng thành công!');
    }
    // Hiển thị form chỉnh sửa
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = JobCategory::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    // Xử lý lưu chỉnh sửa
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'job_category_id' => 'required|exists:job_categories,id',
            'title' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric',
            'location' => 'required|string|max:255',
            'experience_required' => 'nullable|string|max:255',
            'industry' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'description' => 'required|string',
            'benefits' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'required|in:open,closed'
        ]);

        $post->update($request->all());

        return redirect()->route('admin.show')->with('success', 'Cập nhật bài đăng thành công!');
    }
    // Xóa bài đăng
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Xóa bài đăng thành công!');
    }
}
