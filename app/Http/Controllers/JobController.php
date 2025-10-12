<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\JobCategory;

class JobController extends Controller
{
    public function index(Request $request)
    {
        // Lấy danh mục ngành từ bảng job_categories nếu có, nếu không fallback từ posts
        if (class_exists(JobCategory::class)) {
            $jobCategories = JobCategory::pluck('name','id');
        } else {
            $jobCategories = Post::whereNotNull('job_category_id')
                                 ->pluck('job_category_id')
                                 ->unique()
                                 ->values()
                                 ->all();
        }

        $locations = Post::whereNotNull('location')->pluck('location')->unique()->values();

        // Query chính
        $query = Post::query()->where('status', 'open');

        // Lọc theo job_category_id
        if ($request->filled('job_category_id')) {
            $query->where('job_category_id', $request->job_category_id);
        }

        // Lọc theo location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Lọc theo title
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // LỌC NÂNG CAO THEO MỨC LƯƠNG
        if ($request->filled('salary_range')) {
            $salaryRange = $request->salary_range;
            switch ($salaryRange) {
                case '0-100000':
                    $query->whereBetween('salary', [0, 100000]);
                    break;
                case '100000-200000':
                    $query->whereBetween('salary', [100000, 200000]);
                    break;
                case '200000-300000':
                    $query->whereBetween('salary', [200000, 300000]);
                    break;
                case '300000+':
                    $query->where('salary', '>=', 300000);
                    break;
            }
        }

        // LỌC NÂNG CAO THEO VỊ TRÍ CÔNG VIỆC
        if ($request->filled('positions')) {
            $positions = is_array($request->positions) ? $request->positions : [$request->positions];
            $query->whereIn('position', $positions);
        }

        // Sắp xếp
        $sort = $request->get('sort', 'newest');
        if ($sort === 'deadline_asc') {
            $query->orderBy('deadline', 'asc')
                  ->orderByRaw('CASE WHEN deadline IS NULL THEN 1 ELSE 0 END');
        } elseif ($sort === 'deadline_desc') {
            $query->orderBy('deadline', 'desc')
                  ->orderByRaw('CASE WHEN deadline IS NULL THEN 1 ELSE 0 END');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $jobs = $query->paginate(12)->withQueryString();

        return view('job', [
            'industries' => $jobCategories,
            'locations'  => $locations,
            'jobs'       => $jobs
        ]);
    }
}