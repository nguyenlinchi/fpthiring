<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\JobCategory; // nếu có

class JobController extends Controller
{
    public function index(Request $request)
    {
        // Lấy danh mục ngành từ bảng job_categories nếu có, nếu không fallback từ posts
        if (class_exists(JobCategory::class)) {
            $jobCategories = JobCategory::pluck('name','id'); // id => name
        } else {
            $jobCategories = Post::whereNotNull('job_category_id')
                                 ->pluck('job_category_id')
                                 ->unique()
                                 ->values()
                                 ->all();
            // nếu trên là id, bạn có thể map sang tên nếu cần
        }

        $locations = Post::whereNotNull('location')->pluck('location')->unique()->values();

        // IMPORTANT: status là 'open' / 'closed' chứ không phải 1
        $query = Post::query()->where('status', 'open');

        // Lọc theo job_category_id (nếu form gửi job_category_id)
        if ($request->filled('job_category_id')) {
            $query->where('job_category_id', $request->job_category_id);
        }

        // Lọc theo location (dùng LIKE để linh hoạt)
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Lọc theo title
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        $jobs = $query->orderBy('created_at', 'desc')
                      ->paginate(12)
                      ->withQueryString();

        return view('job', [
            'industries' => $jobCategories,
            'locations'  => $locations,
            'jobs'       => $jobs
        ]);
    }

    public function filterByDeadline(Request $request)
    {
        $locations = Post::whereNotNull('location')->pluck('location')->unique()->values();

        $query = Post::query()->where('status', 'open');

        if ($request->filled('job_category_id')) {
            $query->where('job_category_id', $request->job_category_id);
        }
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // sort theo deadline (đẩy NULL xuống cuối)
        $sort = $request->get('sort', 'newest');
        if ($sort === 'oldest') {
            $query->orderBy('deadline', 'desc');
        } else {
            $query->orderBy('deadline', 'asc');
        }
        $query->orderByRaw('CASE WHEN deadline IS NULL THEN 1 ELSE 0 END');

        $jobs = $query->paginate(12)->withQueryString();

        // trả về cùng view 'job'
        return view('job', [
            'industries' => $query->pluck('industry')->unique(), // hoặc JobCategory::pluck...
            'locations' => $locations,
            'jobs' => $jobs
        ]);
    }
}
