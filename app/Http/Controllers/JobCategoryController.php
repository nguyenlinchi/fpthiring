<?php

namespace App\Http\Controllers;

use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class JobCategoryController extends Controller
{
    // Danh sách danh mục
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        $query = JobCategory::query();

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $categories = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    // Form tạo danh mục mới
    public function create()
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        return view('admin.categories.create');
    }

    // Lưu danh mục mới
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:job_categories',
            'description' => 'nullable|string|max:500',
            'status' => 'required|boolean'
        ], [
            'name.required' => 'Vui lòng nhập tên danh mục',
            'name.unique' => 'Tên danh mục đã tồn tại',
            'status.required' => 'Vui lòng chọn trạng thái'
        ]);

        try {
            JobCategory::create([
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
                'slug' => Str::slug($request->name)
            ]);

            return redirect()->route('admin.categories.index')->with('success', 'Thêm danh mục thành công!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi thêm danh mục: ' . $e->getMessage());
        }
    }

    // Form chỉnh sửa danh mục
    public function edit(JobCategory $category)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        return view('admin.categories.edit', compact('category'));
    }

    // Cập nhật danh mục
    public function update(Request $request, JobCategory $category)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:job_categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
            'status' => 'required|boolean'
        ], [
            'name.required' => 'Vui lòng nhập tên danh mục',
            'name.unique' => 'Tên danh mục đã tồn tại',
            'status.required' => 'Vui lòng chọn trạng thái'
        ]);

        try {
            $category->update([
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
                'slug' => Str::slug($request->name)
            ]);

            return redirect()->route('admin.categories.index')->with('success', 'Cập nhật danh mục thành công!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi cập nhật danh mục: ' . $e->getMessage());
        }
    }

    // Xóa danh mục
    public function destroy(JobCategory $category)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
        }

        try {
            // Kiểm tra xem danh mục có bài đăng không
            if ($category->posts()->exists()) {
                return redirect()->back()->with('error', 'Không thể xóa danh mục vì có bài đăng đang sử dụng!');
            }

            $category->delete();

            return redirect()->route('admin.categories.index')->with('success', 'Xóa danh mục thành công!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi xóa danh mục: ' . $e->getMessage());
        }
    }
}