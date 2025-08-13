<?php
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;    
Route::get('/we', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/projects', [ProjectsController::class, 'projects'])->name('pages.projects');
Route::get('/projects', [ProjectController::class, 'index']);
 


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// admin routes//

Route::get('admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


Route::get('/projects', [ProjectController::class, 'publicIndex'])->name('projects.public');

// Dashboard (admin) - show list + create form
Route::middleware(['auth','is_admin'])->group(function () {
    Route::get('/dashboard/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/dashboard/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/dashboard/projects', [ProjectController::class, 'store'])->name('projects.store');
    // optionally edit/update/delete routes...
});
// middleware for admin routes//
// Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
//     Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

//     Route::resource('/projects', ProjectController::class);
// });


// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
// });



// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/admin/dashboard', [AdminAuthController::class, 'index'])->name('admin.dashboard');
// });




// projects routes//
// Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
//     Route::resource('/projects', \App\Http\Controllers\Admin\ProjectController::class);
// });

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Route::middleware(['auth', 'is_admin'])->group(function () {
//     Route::resource('projects', ProjectController::class);
// });


Route::resource('projects', ProjectController::class);
Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
 //Logout route//
 Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



 //portfolio//
Route::get('/portfolio', [ProjectController::class, 'publicIndex'])->name('portfolio');