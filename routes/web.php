<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentExamController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::get('/verify-email', [AuthController::class, 'showVerifyEmail'])->name('verification.notice');
Route::get('/confirm-password', [AuthController::class, 'showConfirmPassword'])->name('password.confirm');
Route::post('/confirm-password', [AuthController::class, 'confirmPassword']);

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Student routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', function () {
        return view('student.dashboard');
    })->name('dashboard');

    Route::get('/exams', [StudentExamController::class, 'index'])->name('exams.index');
    Route::post('/exams/{exam}/start', [StudentExamController::class, 'start'])->name('exams.start');
    Route::get('/exams/{exam}/take/{result}', [StudentExamController::class, 'take'])->name('exams.take');
    Route::post('/exams/{exam}/submit/{result}', [StudentExamController::class, 'submit'])->name('exams.submit');
    
    Route::get('/results', [StudentExamController::class, 'myResults'])->name('results.index');
    Route::get('/results/{result}', [StudentExamController::class, 'showResult'])->name('results.show');
});

// Teacher routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', function () {
        return view('teacher.dashboard');
    })->name('dashboard');
 


    // Subject management (basic routes)
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('/subjects/{subject}', [SubjectController::class, 'show'])->name('subjects.show');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::match(['put', 'patch'], '/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

    // Exam management (basic routes)
    Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/create', [ExamController::class, 'create'])->name('exams.create');
    Route::post('/exams', [ExamController::class, 'store'])->name('exams.store');
    Route::get('/exams/{exam}', [ExamController::class, 'show'])->name('exams.show');
    Route::get('/exams/{exam}/edit', [ExamController::class, 'edit'])->name('exams.edit');
    Route::match(['put', 'patch'], '/exams/{exam}', [ExamController::class, 'update'])->name('exams.update');
    Route::delete('/exams/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');
    

    // Question management
    
    Route::get('/exams/{exam}/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/exams/{exam}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

    // Results
    Route::get('/results', [ResultController::class, 'index'])->name('results.index');
    Route::get('/results/{result}', [ResultController::class, 'show'])->name('results.show');
    Route::get('/results/print/all', [ResultController::class, 'print'])->name('results.print');

    // Student management
    Route::get('/students', [UserController::class, 'index'])->name('users.index');
    Route::get('/students/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/students', [UserController::class, 'store'])->name('users.store');
    Route::get('/students/{user}/credentials', [UserController::class, 'showCredentials'])->name('users.show-credentials');
    Route::get('/students/bulk-create', [UserController::class, 'bulkCreate'])->name('users.bulk-create');
    Route::post('/students/bulk-store', [UserController::class, 'bulkStore'])->name('users.bulk-store');
    Route::delete('/students/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// Admin routes (optional - for future expansion)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});