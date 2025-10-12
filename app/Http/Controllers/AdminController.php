<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\Application; 
use App\Models\News; 
use Illuminate\Http\Request;
use App\Models\Comment;


class AdminController extends Controller
{
    // Dashboard admin
 public function index()
{
    $user = Auth::user();
    if (!$user || $user->level != 1) {
        return redirect()->route('home');
    }

    // Thống kê tổng
    $postsCount = Post::count();
    $applicationsCount = Application::count();
    $newsCount = News::count();
    $commentsCount = Comment::count();

    // Thống kê hôm nay
    $today = now()->format('Y-m-d');
    $todayPosts = Post::whereDate('created_at', $today)->count();
    $todayApplications = Application::whereDate('created_at', $today)->count();
    $todayNews = News::whereDate('created_at', $today)->count();
    $todayComments = Comment::whereDate('created_at', $today)->count();

    // Bài đăng gần đây
    $recentPosts = Post::latest()->take(5)->get();

    // Thống kê bài đăng 7 ngày gần nhất
    $postStats = [];
    $dateLabels = [];
    
    for ($i = 6; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $dateFormatted = $date->format('Y-m-d');
        $dayLabel = $date->format('d/m'); // Định dạng ngày/tháng
        
        $postCount = Post::whereDate('created_at', $dateFormatted)->count();
        
        $postStats[] = $postCount;
        $dateLabels[] = $dayLabel;
    }

    return view('admin.show', compact(
        'postsCount',
        'applicationsCount',
        'newsCount',
        'commentsCount',
        'todayPosts',
        'todayApplications',
        'todayNews',
        'todayComments',
        'recentPosts',
        'postStats',
        'dateLabels'
    ));
}


    // Thống kê bài đăng
    public function show()
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home');
        }

        $posts = Post::orderBy('created_at', 'desc')->get();
        return view('admin.show', compact('posts'));
    }

    // Trang quản lý hồ sơ ứng tuyển
    public function applications(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home');
        }

        $query = Application::query();

        // Tìm kiếm theo tên hoặc vị trí
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('position', 'like', "%$search%");
            });
        }

        // Phân trang 10 bản ghi
        $applications = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.applications', compact('applications'));
    }

    // Xem chi tiết hồ sơ
    public function applicationDetail($id)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home');
        }

        $application = Application::findOrFail($id);
        return view('admin.application_detail', compact('application'));
    }

    // Cập nhật trạng thái hồ sơ (duyệt / từ chối)
    public function updateApplicationStatus(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || $user->level != 1) {
            return redirect()->route('home');
        }

        $request->validate([
            'status' => 'required|in:Đang chờ,Duyệt,Từ chối'
        ]);

        $application = Application::findOrFail($id);
        $application->status = $request->status;
        $application->save();

        return redirect()->route('admin.applications')->with('success', 'Cập nhật trạng thái thành công.');
    }
    public function newsIndex(Request $request)
        {
            $user = Auth::user();
            if (!$user || $user->level != 1) {
                return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
            }

            $query = News::query();

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                    ->orWhere('tag', 'like', "%{$search}%");
                });
            }

            // gọi biến là $news để view dùng được
            $news = $query->orderBy('created_at', 'desc')->paginate(10);

            return view('admin.news.index', compact('news'));
        }
        public function newsCreate() {
                return view('admin.news.create');
            }

        public function newsStore(Request $request) {
            // validate + lưu vào bảng news
        }

        public function newsEdit($id) {
            $news = News::findOrFail($id);
            return view('admin.news.edit', compact('news'));
        }

        public function newsUpdate(Request $request, $id) {
            // validate + update bản ghi
        }

        public function newsDestroy($id) {
            // xóa bản ghi
        }
        public function commentsIndex(Request $request)
        {
            $user = Auth::user();

            // chỉ admin (level = 1) mới được truy cập
            if (!$user || $user->level != 1) {
                return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
            }

            $query = Comment::query();

            // tìm kiếm theo nội dung hoặc user_id
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('content', 'like', "%$search%")
                    ->orWhere('user_id', $search);
            }

            $comments = $query->orderBy('created_at', 'desc')->paginate(10);

            return view('admin.comments.index', compact('comments'));
        }
        public function commentsDestroy($id)
        {
            $user = Auth::user();
            if (!$user || $user->level != 1) {
                return redirect()->route('home')->with('error', 'Bạn không có quyền');
            }

            $comment = Comment::findOrFail($id);
            $comment->delete();

            return redirect()->route('admin.comments.index')->with('success', 'Đã xóa bình luận');
        }


}
