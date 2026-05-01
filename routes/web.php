<?php

use Illuminate\Support\Facades\Route;

// AUTH
use App\Http\Controllers\AuthController;

// USER CONTROLLERS
use App\Http\Controllers\UserQuizController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\LiterasiDataController;
use App\Http\Controllers\TanggapanController;

// ADMIN CONTROLLERS
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\HasilQuizController;
use App\Http\Controllers\UserController;

// MODELS
use App\Models\Materi;
use App\Models\Tanggapan;


/*
|--------------------------------------------------------------------------
| LANDING PAGE (PUBLIK)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $materi   = Materi::latest()->get();
    $tanggapan = Tanggapan::latest()->take(3)->get();

    return view('dashboard', compact('materi','tanggapan'));
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.process');
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register'])->name('register.process');


/*
|--------------------------------------------------------------------------
| LITERASI DATA (PUBLIK)
|--------------------------------------------------------------------------
*/
Route::get('/literasi-data', [LiterasiDataController::class,'userIndex'])
    ->name('literasi.data');


/*
|--------------------------------------------------------------------------
| USER (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', function () {
        $materi     = Materi::latest()->get();
        $tanggapan  = Tanggapan::latest()->take(3)->get();

        return view('dashboard', compact('materi', 'tanggapan'));
    })->name('dashboard');


    /*
    ================= PROFIL =================
    */
    Route::get('/profil', [ProfilController::class,'index'])
        ->name('profil');

    Route::post('/profil/foto', [ProfilController::class,'updateFoto'])
        ->name('profil.foto');


    /*
    ================= QUIZ USER =================
    */
    Route::get('/materi/{materi}/quiz', [UserQuizController::class,'show'])
        ->name('materi.quiz.user');

    Route::post('/materi/{materi}/quiz', [UserQuizController::class,'submit'])
        ->name('materi.quiz.submit');


    /*
    ================= SERTIFIKAT =================
    */
    Route::get('/sertifikat/{materi}', [SertifikatController::class,'download'])
        ->name('sertifikat.download');


    /*
    |--------------------------------------------------------------------------
    | ADMIN AREA
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/dashboard',[AdminDashboardController::class,'index'])
        ->name('admin.dashboard');

    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {

            // MATERI
            Route::resource('materi', LiterasiDataController::class)
                ->except(['show']);

            /*
            ================= QUIZ ADMIN =================
            */
            Route::get('materi/{materi}/quiz', [QuizController::class, 'index'])
                ->name('materi.quiz.index');

            Route::get('materi/{materi}/quiz/create', [QuizController::class, 'create'])
                ->name('materi.quiz.create');

            Route::post('materi/{materi}/quiz', [QuizController::class, 'store'])
                ->name('materi.quiz.store');

            // EDIT QUIZ
            Route::get('quiz/{id}/edit', [QuizController::class, 'edit'])
                ->name('quiz.edit');

            Route::post('quiz/{id}/update', [QuizController::class, 'update'])
                ->name('quiz.update');

            Route::delete('quiz/{id}/delete', [QuizController::class, 'destroy'])
                ->name('quiz.delete');

            /*
            ================= USER ADMIN =================
            */
            Route::resource('user', UserController::class);

        });

});


/*
|--------------------------------------------------------------------------
| MATERI READ
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->post(
    '/materi/{materi}/read',
    [LiterasiDataController::class,'markAsRead']
)->name('materi.read');


/*
|--------------------------------------------------------------------------
| TANGGAPAN
|--------------------------------------------------------------------------
*/
Route::get('/tanggapan', [TanggapanController::class, 'form'])
    ->name('tanggapan.form');

Route::post('/tanggapan', [TanggapanController::class, 'store'])
    ->name('tanggapan.store');


/*
|--------------------------------------------------------------------------
| DETAIL MATERI
|--------------------------------------------------------------------------
*/
Route::get('/materi/{id}', [LiterasiDataController::class, 'show'])
    ->name('materi.show');


/*
|--------------------------------------------------------------------------
| HASIL QUIZ (ADMIN)
|--------------------------------------------------------------------------
*/
Route::get('/admin/hasil-quiz', [HasilQuizController::class, 'index'])
    ->name('hasil-quiz.index');


Route::get('/Kontak', function () {
    return redirect('/#kontak');
});


/*
|--------------------------------------------------------------------------
| ADMIN SERTIFIKAT
|--------------------------------------------------------------------------
*/
Route::get('/admin/sertifikat', [SertifikatController::class, 'index'])
    ->name('admin.sertifikat.index');


/*
|--------------------------------------------------------------------------
| PROGRESS PESERTA
|--------------------------------------------------------------------------
*/
Route::get('/admin/progress', [AdminDashboardController::class, 'progressPeserta'])
    ->name('admin.progress');


/*
|--------------------------------------------------------------------------
| EXPORT USER
|--------------------------------------------------------------------------
*/
Route::get('/admin/users/export', [UserController::class, 'export'])
    ->name('admin.users.export');


/*
|--------------------------------------------------------------------------
| EXPORT HASIL QUIZ
|--------------------------------------------------------------------------
*/
Route::get('/admin/hasil-quiz/export', [HasilQuizController::class, 'export'])
    ->name('hasil.export');