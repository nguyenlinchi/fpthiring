<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\Application;

class ProfileController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        // Lấy hồ sơ ứng tuyển của user
        $applications = Application::where('user_id', $user->id)
            ->with('post') // load công việc đã ứng tuyển
            ->get();

        return view('profile.index', compact('user', 'applications'));
    }
    // Hiển thị form apply (đã có)
    public function apply($id)
    {
        $user = Auth::user();
        $job = Post::findOrFail($id);
        return view('profile.apply', compact('user', 'job'));
    }

    // Lưu hồ sơ mới
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'birth_date' => 'nullable|date',
            'phone'      => 'nullable|string|max:20',
            'address'    => 'nullable|string|max:255',
            'avatar'     => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only(['first_name','last_name','birth_date','phone','address']);
        $data['user_id'] = Auth::id();

        // Upload avatar nếu có
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        Application::create($data);

        return redirect()->back()->with('success', 'Hồ sơ đã được tạo thành công!');
    }

    // Lưu hồ sơ ứng tuyển
    public function storeApply(Request $request, $id)
    {
        $user = Auth::user();
        $job = Post::findOrFail($id);

        // Validation dữ liệu
        $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'birth_date'    => 'nullable|date',
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:255',
            'position'      => 'nullable|string|max:255',
            'cover_letter'  => 'nullable|string',
        ]);

        // Tạo hồ sơ ứng tuyển mới
        $application = new Application();
        $application->user_id      = $user->id;
        $application->post_id      = $job->id;
        $application->first_name   = $request->first_name;
        $application->last_name    = $request->last_name;
        $application->birth_date   = $request->birth_date;
        $application->phone        = $request->phone;
        $application->address      = $request->address;
        $application->position     = $request->position;
        $application->note         = $request->cover_letter; // lưu thư xin việc vào cột note
        $application->status       = 'pending'; // mặc định trạng thái

        $application->save();

        return redirect()->route('jobs.show', $job->id)
                         ->with('success', 'Bạn đã nộp hồ sơ thành công!');
    }
    public function update(Request $request, $id)
{
    $application = Application::findOrFail($id);

    // Validate
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'avatar'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        // các trường khác...
    ]);

    // Lưu thông tin cơ bản
    $application->first_name = $request->first_name;
    $application->last_name  = $request->last_name;
    $application->birth_date = $request->birth_date;
    $application->phone      = $request->phone;
    $application->address    = $request->address;
    $application->note       = $request->note;

    // Upload avatar nếu có
    if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->storeAs('public/avatars', $filename); // Lưu vào storage/app/public/avatars
        $application->avatar = 'avatars/'.$filename;
    }

    $application->save();

    return redirect()->back()->with('success', 'Cập nhật hồ sơ thành công!');
}


}
