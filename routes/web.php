<?php use Illuminate\Support\Facades\Route; use App\Http\Controllers\LinkController; use App\Http\Controllers\AuthController;
Route::get('/', [LinkController::class, 'landing'])->name('landing');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [LinkController::class, 'dashboard'])->name('dashboard');
    Route::post('/links', [LinkController::class, 'store']);
    Route::delete('/links/{link}', [LinkController::class, 'destroy']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::get('/u/{username}', [LinkController::class, 'profile']);
Route::get('/login', [AuthController::class, 'showLogin']); Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']); Route::post('/register', [AuthController::class, 'register']);
