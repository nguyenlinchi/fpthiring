<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;


// Trang mặc định → về Home (ai cũng vào được)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Các trang ai cũng xem được
Route::get('/job', [JobController::class, 'index'])->name('job.index');
// Route::get('/show', [ShowController::class, 'index'])->name('show.index');
Route::get('/jobs/{id}', [ShowController::class, 'show'])->name('jobs.show');
Route::middleware(['auth'])->group(function () {
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
});
Route::middleware('auth')->group(function () {
    Route::post('/comment/{comment}/like', [CommentController::class, 'like'])->name('comments.like');
    Route::post('/comment/{comment}/reply', [CommentController::class, 'reply'])->name('comments.reply');
});

// Auth
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// User (phải login mới vào được)
Route::middleware('auth')->group(function () {
    // Admin (login + kiểm tra role trong controller)
    // Admin Dashboard - gọi AdminController
    // Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/show', [AdminController::class, 'index'])->name('admin.show'); // CÙNG method index()

    Route::get('/admin/posts', [PostController::class, 'index'])->name('admin.posts.index');
    Route::get('/admin/posts/{id}', [PostController::class, 'show'])->name('admin.posts.show');
    Route::get('/admin/posts/{id}/edit', [PostController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/admin/posts/{id}', [PostController::class, 'update'])->name('admin.posts.update');
    // Bài đăng
    Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
    Route::post('/post/store', [PostController::class, 'store'])->name('post.store');
    Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::put('/posts/{id}', [PostController::class, 'update'])->name('post.update');
});
// Trang hồ sơ cá nhân để apply
// Route::middleware('auth')->get('/profile/apply/{id}', [ProfileController::class, 'apply'])->name('profile.apply');
// Hiển thị form apply (chỉ cho user đã đăng nhập)
Route::middleware('auth')->group(function() {
    Route::get('/profile/apply/{id}', [ProfileController::class, 'apply'])
         ->name('profile.apply');

    Route::post('/profile/apply/{id}', [ProfileController::class, 'storeApply'])
         ->name('profile.apply.store');
});
Route::middleware('auth')->get('/profile', [ProfileController::class, 'index'])->name('profile.index');
Route::post('/profile', [ProfileController::class, 'store'])->name('profile.store');
Route::middleware('auth')->put('/profile/update/{id}', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/gioi-thieu', function () {
    return view('about'); // view about.blade.php
})->name('about');

Route::get('/tin-tuc', [NewsController::class, 'news'])->name('news');
Route::get('/su-kien', [NewsController::class, 'events'])->name('events');

Route::middleware('auth')->group(function() {
    // Quản lý hồ sơ ứng tuyển
    Route::get('/admin/applications', [AdminController::class, 'applications'])->name('admin.applications');
    Route::get('/admin/applications/{id}', [AdminController::class, 'applicationDetail'])->name('admin.application.detail');
    Route::post('/admin/applications/{id}/update-status', [AdminController::class, 'updateApplicationStatus'])->name('admin.application.updateStatus');
    Route::get('/admin/news', [AdminController::class, 'newsIndex'])->name('admin.news.index');

    Route::get('/admin/news', [AdminController::class, 'newsIndex'])->name('admin.news.index');
    Route::get('/admin/news/create', [AdminController::class, 'newsCreate'])->name('admin.news.create');   
    Route::post('/admin/news', [AdminController::class, 'newsStore'])->name('admin.news.store');          
    Route::get('/admin/news/{id}/edit', [AdminController::class, 'newsEdit'])->name('admin.news.edit');   
    Route::put('/admin/news/{id}', [AdminController::class, 'newsUpdate'])->name('admin.news.update');   
    Route::delete('/admin/news/{id}', [AdminController::class, 'newsDestroy'])->name('admin.news.destroy'); 
    Route::get('/admin/comments', [AdminController::class, 'commentsIndex'])->name('admin.comments.index');
    Route::delete('/admin/comments/{id}', [AdminController::class, 'commentsDestroy'])->name('admin.comments.destroy');

});

// Trang quản lý bài đăng (admin)
Route::get('/admin/posts', [PostController::class, 'adminIndex'])->name('admin.posts.index');
Route::get('/admin/posts/{id}/edit', [PostController::class, 'edit'])->name('post.edit');
Route::put('/admin/posts/{id}', [PostController::class, 'update'])->name('post.update');
Route::delete('/admin/posts/{id}', [PostController::class, 'destroy'])->name('post.destroy');

// Quản lý người dùng
Route::prefix('admin/users')->name('admin.users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    Route::patch('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggleStatus');
});

// Quản lý danh mục công việc
Route::prefix('admin/categories')->name('admin.categories.')->group(function () {
    Route::get('/', [JobCategoryController::class, 'index'])->name('index');
    Route::get('/create', [JobCategoryController::class, 'create'])->name('create');
    Route::post('/', [JobCategoryController::class, 'store'])->name('store');
    Route::get('/{category}/edit', [JobCategoryController::class, 'edit'])->name('edit');
    Route::put('/{category}', [JobCategoryController::class, 'update'])->name('update');
    Route::delete('/{category}', [JobCategoryController::class, 'destroy'])->name('destroy');
});


Route::get('/account/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/jobs/filter-deadline', [JobController::class, 'filterByDeadline'])->name('jobs.filter.deadline');

Route::view('/chatbot', 'chatbot');          // trang chat UI
Route::post('/chat', [ChatController::class, 'chat']); // API POST
Route::post('/chat', [ChatController::class, 'chat'])->name('chat');
