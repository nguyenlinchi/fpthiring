<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class ProfileController extends Controller
{
    // Hiển thị trang hồ sơ để apply job
    public function apply($id)
    {
        $user = Auth::user();
        $job  = Post::findOrFail($id);

        return view('profile.apply', compact('user', 'job'));
    }

    // Xử lý submit form apply
    public function store(Request $request, $id)
    {
        $request->validate([
            'cover_letter' => 'required|string|max:2000',
        ]);

        $job = Post::findOrFail($id);

        // TODO: Lưu dữ liệu ứng tuyển vào DB (ví dụ bảng job_applications)
        // Ví dụ nếu bạn đã có model JobApplication và quan hệ:
        // JobApplication::create([
        //     'user_id'      => Auth::id(),
        //     'post_id'      => $job->id,
        //     'cover_letter' => $request->cover_letter,
        // ]);

        // Tạm thời chỉ redirect kèm thông báo thành công
        return redirect()
            ->route('jobs.show', $job->id)
            ->with('success', 'Ứng tuyển thành công! Chúng tôi sẽ liên hệ sớm.');
    }
}
