<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    // Danh sách người dùng
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        $query = User::query();

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Lọc theo level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    // Form tạo người dùng mới
    public function create()
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        return view('admin.users.create');
    }

    // Lưu người dùng mới
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => 'nullable|string|max:15',
            'level' => 'required|in:0,1',
            'status' => 'required|in:active,inactive'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'level' => $request->level,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Thêm người dùng thành công!');
    }

    // Form chỉnh sửa người dùng
    public function edit(User $user)
    {
        $authUser = Auth::user();
        if (!$authUser || $authUser->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        return view('admin.users.edit', compact('user'));
    }

    // Cập nhật người dùng
    public function update(Request $request, User $user)
    {
        $authUser = Auth::user();
        if (!$authUser || $authUser->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:15',
            'level' => 'required|in:0,1',
            'status' => 'required|in:active,inactive'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'level' => $request->level,
            'status' => $request->status,
        ];

        // Chỉ cập nhật password nếu có
        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công!');
    }

    // Xóa người dùng
    public function destroy(User $user)
    {
        $authUser = Auth::user();
        if (!$authUser || $authUser->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        // Không cho xóa chính mình
        if ($user->id === $authUser->id) {
            return redirect()->back()->with('error', 'Bạn không thể xóa tài khoản của chính mình!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Xóa người dùng thành công!');
    }

    // Bật/tắt trạng thái người dùng
    public function toggleStatus(User $user)
    {
        $authUser = Auth::user();
        if (!$authUser || $authUser->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        $user->update([
            'status' => $user->status === 'active' ? 'inactive' : 'active'
        ]);

        $status = $user->status === 'active' ? 'kích hoạt' : 'vô hiệu hóa';
        return redirect()->back()->with('success', "Đã {$status} người dùng thành công!");
    }
}