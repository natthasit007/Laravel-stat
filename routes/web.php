<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\InstructorPortfolioController;
use App\Http\Controllers\StudentPortfolioController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\FeaturedVideoController;

// Public routes
Route::get('/', [ViewController::class, 'view'])->name('home');
Route::get('/show/{post}', [ViewController::class, 'show'])->name('public.show');
Route::get('/info', function () {
    // This route will show information about the main page content
    $posts = \App\Models\Post::all();

    return response()->json([
        'total_posts' => $posts->count(),
        'posts_by_category' => $posts->groupBy('main')->map(function ($group) {
            return $group->count();
        }),
        'sample_posts' => $posts->take(5)->map(function ($post) {
            return [
                'id' => $post->id,
                'title' => $post->title,
                'main' => $post->main,
                'category' => $post->category,
                'content_preview' => mb_substr($post->content, 0, 100) . '...'
            ];
        })
    ]);
})->name('info');

// User authentication routes
Route::get('/login', [UserController::class, 'showLoginForm'])->name('user.login');
Route::post('/login', [UserController::class, 'login']);
Route::get('/register', [UserController::class, 'showRegistrationForm'])->name('user.register');
Route::post('/register', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout'])->name('user.logout');

// User protected routes
Route::middleware(['auth.user'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
});

// Admin authentication routes
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin routes (protected by auth middleware)
Route::middleware(['auth.admin:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    // Post management
    Route::get('/admin/posts', [PostController::class, 'index'])->name('admin.posts.index');
    Route::get('/admin/posts/create', [PostController::class, 'create'])->name('admin.posts.create');
    Route::post('/admin/posts', [PostController::class, 'store'])->name('admin.posts.store');
    Route::get('/admin/posts/{post}', [PostController::class, 'show'])->name('admin.posts.show');
    Route::get('/admin/posts/{post}/edit', [PostController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/admin/posts/{post}', [PostController::class, 'update'])->name('admin.posts.update');
    Route::delete('/admin/posts/{post}', [PostController::class, 'destroy'])->name('admin.posts.destroy');

    // Course management
    Route::get('/admin/courses', [CourseController::class, 'index'])->name('admin.courses.index');
    Route::get('/admin/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
    Route::post('/admin/courses', [CourseController::class, 'store'])->name('admin.courses.store');
    Route::get('/admin/courses/{course}', [CourseController::class, 'show'])->name('admin.courses.show');
    Route::get('/admin/courses/{course}/edit', [CourseController::class, 'edit'])->name('admin.courses.edit');
    Route::put('/admin/courses/{course}', [CourseController::class, 'update'])->name('admin.courses.update');
    Route::delete('/admin/courses/{course}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');

    // Career management
    Route::get('/admin/careers', [CareerController::class, 'index'])->name('admin.careers.index');
    Route::get('/admin/careers/create', [CareerController::class, 'create'])->name('admin.careers.create');
    Route::post('/admin/careers', [CareerController::class, 'store'])->name('admin.careers.store');
    Route::get('/admin/careers/{career}', [CareerController::class, 'show'])->name('admin.careers.show');
    Route::get('/admin/careers/{career}/edit', [CareerController::class, 'edit'])->name('admin.careers.edit');
    Route::put('/admin/careers/{career}', [CareerController::class, 'update'])->name('admin.careers.update');
    Route::delete('/admin/careers/{career}', [CareerController::class, 'destroy'])->name('admin.careers.destroy');

    // Instructor management
    Route::get('/admin/instructors', [InstructorController::class, 'index'])->name('admin.instructors.index');
    Route::get('/admin/instructors/create', [InstructorController::class, 'create'])->name('admin.instructors.create');
    Route::post('/admin/instructors', [InstructorController::class, 'store'])->name('admin.instructors.store');
    Route::get('/admin/instructors/{instructor}', [InstructorController::class, 'show'])->name('admin.instructors.show');
    Route::get('/admin/instructors/{instructor}/edit', [InstructorController::class, 'edit'])->name('admin.instructors.edit');
    Route::put('/admin/instructors/{instructor}', [InstructorController::class, 'update'])->name('admin.instructors.update');
    Route::delete('/admin/instructors/{instructor}', [InstructorController::class, 'destroy'])->name('admin.instructors.destroy');

    // Laboratory management
    Route::get('/admin/laboratories', [LaboratoryController::class, 'index'])->name('admin.laboratories.index');
    Route::get('/admin/laboratories/create', [LaboratoryController::class, 'create'])->name('admin.laboratories.create');
    Route::post('/admin/laboratories', [LaboratoryController::class, 'store'])->name('admin.laboratories.store');
    Route::get('/admin/laboratories/{laboratory}', [LaboratoryController::class, 'show'])->name('admin.laboratories.show');
    Route::get('/admin/laboratories/{laboratory}/edit', [LaboratoryController::class, 'edit'])->name('admin.laboratories.edit');
    Route::put('/admin/laboratories/{laboratory}', [LaboratoryController::class, 'update'])->name('admin.laboratories.update');
    Route::delete('/admin/laboratories/{laboratory}', [LaboratoryController::class, 'destroy'])->name('admin.laboratories.destroy');

    // Activity management
    Route::get('/admin/activities', [ActivityController::class, 'index'])->name('admin.activities.index');
    Route::get('/admin/activities/create', [ActivityController::class, 'create'])->name('admin.activities.create');
    Route::post('/admin/activities', [ActivityController::class, 'store'])->name('admin.activities.store');
    Route::get('/admin/activities/{activity}', [ActivityController::class, 'show'])->name('admin.activities.show');
    Route::get('/admin/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('admin.activities.edit');
    Route::put('/admin/activities/{activity}', [ActivityController::class, 'update'])->name('admin.activities.update');
    Route::delete('/admin/activities/{activity}', [ActivityController::class, 'destroy'])->name('admin.activities.destroy');

    // Instructor portfolio management
    Route::get('/admin/instructor-portfolios', [InstructorPortfolioController::class, 'index'])->name('admin.instructor-portfolios.index');
    Route::get('/admin/instructor-portfolios/create', [InstructorPortfolioController::class, 'create'])->name('admin.instructor-portfolios.create');
    Route::post('/admin/instructor-portfolios', [InstructorPortfolioController::class, 'store'])->name('admin.instructor-portfolios.store');
    Route::get('/admin/instructor-portfolios/{instructor_portfolio}', [InstructorPortfolioController::class, 'show'])->name('admin.instructor-portfolios.show');
    Route::get('/admin/instructor-portfolios/{instructor_portfolio}/edit', [InstructorPortfolioController::class, 'edit'])->name('admin.instructor-portfolios.edit');
    Route::put('/admin/instructor-portfolios/{instructor_portfolio}', [InstructorPortfolioController::class, 'update'])->name('admin.instructor-portfolios.update');
    Route::delete('/admin/instructor-portfolios/{instructor_portfolio}', [InstructorPortfolioController::class, 'destroy'])->name('admin.instructor-portfolios.destroy');

    // Student portfolio management
    Route::get('/admin/student-portfolios', [StudentPortfolioController::class, 'index'])->name('admin.student-portfolios.index');
    Route::get('/admin/student-portfolios/create', [StudentPortfolioController::class, 'create'])->name('admin.student-portfolios.create');
    Route::post('/admin/student-portfolios', [StudentPortfolioController::class, 'store'])->name('admin.student-portfolios.store');
    Route::get('/admin/student-portfolios/{student_portfolio}', [StudentPortfolioController::class, 'show'])->name('admin.student-portfolios.show');
    Route::get('/admin/student-portfolios/{student_portfolio}/edit', [StudentPortfolioController::class, 'edit'])->name('admin.student-portfolios.edit');
    Route::put('/admin/student-portfolios/{student_portfolio}', [StudentPortfolioController::class, 'update'])->name('admin.student-portfolios.update');
    Route::delete('/admin/student-portfolios/{student_portfolio}', [StudentPortfolioController::class, 'destroy'])->name('admin.student-portfolios.destroy');

    // Alumni management
    Route::get('/admin/alumnis', [AlumniController::class, 'index'])->name('admin.alumnis.index');
    Route::get('/admin/alumnis/create', [AlumniController::class, 'create'])->name('admin.alumnis.create');
    Route::post('/admin/alumnis', [AlumniController::class, 'store'])->name('admin.alumnis.store');
    Route::get('/admin/alumnis/{alumni}', [AlumniController::class, 'show'])->name('admin.alumnis.show');
    Route::get('/admin/alumnis/{alumni}/edit', [AlumniController::class, 'edit'])->name('admin.alumnis.edit');
    Route::put('/admin/alumnis/{alumni}', [AlumniController::class, 'update'])->name('admin.alumnis.update');
    Route::delete('/admin/alumnis/{alumni}', [AlumniController::class, 'destroy'])->name('admin.alumnis.destroy');

    // Featured video management
    Route::get('/admin/featured-videos', [FeaturedVideoController::class, 'index'])->name('admin.featured-videos.index');
    Route::get('/admin/featured-videos/create', [FeaturedVideoController::class, 'create'])->name('admin.featured-videos.create');
    Route::post('/admin/featured-videos', [FeaturedVideoController::class, 'store'])->name('admin.featured-videos.store');
    Route::get('/admin/featured-videos/{featured_video}', [FeaturedVideoController::class, 'show'])->name('admin.featured-videos.show');
    Route::get('/admin/featured-videos/{featured_video}/edit', [FeaturedVideoController::class, 'edit'])->name('admin.featured-videos.edit');
    Route::put('/admin/featured-videos/{featured_video}', [FeaturedVideoController::class, 'update'])->name('admin.featured-videos.update');
    Route::delete('/admin/featured-videos/{featured_video}', [FeaturedVideoController::class, 'destroy'])->name('admin.featured-videos.destroy');
});
