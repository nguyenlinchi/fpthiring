<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;


// Trang mặc định → về Home (ai cũng vào được)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Các trang ai cũng xem được
Route::get('/job', [JobController::class, 'index'])->name('job.index');
// Route::get('/show', [ShowController::class, 'index'])->name('show.index');
Route::get('/jobs/{id}', [ShowController::class, 'show'])->name('jobs.show');


// Auth
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// User (phải login mới vào được)
Route::middleware('auth')->group(function () {
    // Admin (login + kiểm tra role trong controller)
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/show', [AdminController::class, 'show'])->name('admin.show');

    // Bài đăng
    Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
    Route::post('/post/store', [PostController::class, 'store'])->name('post.store');
    Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::put('/posts/{id}', [PostController::class, 'update'])->name('post.update');
});
// Trang hồ sơ cá nhân để apply
// Route::middleware('auth')->get('/profile/apply/{id}', [ProfileController::class, 'apply'])->name('profile.apply');
// Hiển thị form apply (chỉ cho user đã đăng nhập)
Route::middleware('auth')->get('/profile/apply/{id}', [ProfileController::class, 'apply'])
    ->name('profile.apply');

// Xử lý submit apply (POST, cũng yêu cầu đăng nhập)
Route::middleware('auth')->post('/profile/apply/{id}', [ProfileController::class, 'store'])
    ->name('profile.apply.store');
