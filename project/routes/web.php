<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| หน้าแรก / Users
|--------------------------------------------------------------------------
*/
Route::get('/', [UserController::class, 'index']);
// Route::get('/user', [UserController::class, 'index']);
Route::resource('users', UserController::class);


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

// ✅ Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// ✅ Register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// ✅ Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ✅ Dashboard (หลังล็อกอิน)
Route::get('/dashboard', function() {
    return "Welcome, " . session('username');
})->name('dashboard');


/*
|--------------------------------------------------------------------------
| Feed / Post Routes (ต้องล็อกอินก่อน)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.session'])->group(function () {

    // ✅ Filter ตาม category (ต้องอยู่ก่อน feed ทั้งหมด)
    Route::get('/feed/category/{category_id}', [PostController::class, 'filterByCategory'])->name('feed.category');

    // ✅ หน้า Feed หลัก
    Route::get('/', [PostController::class, 'index'])->name('feed');
    Route::get('/feed', [PostController::class, 'index'])->name('feed');

    // ✅ สร้างโพสต์ใหม่
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    
    // ✅ คอมเมนต์
    Route::post('/comments/{post}', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/comments/{id}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{id}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // ✅ แก้ไขโพสต์
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');

    // ✅ ลบโพสต์
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    /*
    |--------------------------------------------------------------------------
    | Categories Routes (เฉพาะ admin)
    |--------------------------------------------------------------------------
    */
    Route::get('/categories', [CategoriesController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoriesController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoriesController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

    /*
    |--------------------------------------------------------------------------
    | Profile Routes (ใหม่) - ปลอดภัยด้วย middleware
    |--------------------------------------------------------------------------
    */
    Route::get('/profile/{user_id}', [UserController::class, 'show'])->name('profile.show');

    // แก้ไขโปรไฟล์
    Route::get('/profile/{user_id}/edit', [UserController::class, 'editProfile'])
         ->name('profile.edit')
         ->middleware('canEditProfile');

    Route::put('/profile/{user_id}', [UserController::class, 'updateProfile'])
         ->name('profile.update')
         ->middleware('canEditProfile');
});
