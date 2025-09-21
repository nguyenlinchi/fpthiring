<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\CommentReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // Lưu bình luận
    public function store(Request $request, $postId)
    {
        $request->validate([
            'satisfaction'  => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:500'
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $postId,
            'satisfaction'  => $request->satisfaction,
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Your comment has been added successfully!');
    }
    // Like comment
    public function like(Request $request, $commentId)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        CommentLike::firstOrCreate([
            'comment_id' => $commentId,
            'user_id' => $user->id,
        ]);

        return back();
    }

    // Reply comment
    public function reply(Request $request, $commentId)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        CommentReply::create([
            'comment_id' => $commentId,
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        return back();
    }
}
