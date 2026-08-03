<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/skills', function () {
    return view('skills');
});

Route::get('/contact', function () {
    return view('contact');
});


/*
|--------------------------------------------------------------------------
| PROJECT USER
|--------------------------------------------------------------------------
*/

Route::get('/project', [ProjectController::class, 'index']);


/*
|--------------------------------------------------------------------------
| ADMIN ENTRY (GERBANG)
|--------------------------------------------------------------------------
*/

Route::get('/admin', function () {

    if (session('is_admin')) {
        return redirect('/admin/project');
    }

    return redirect('/admin/login');
});


/*
|--------------------------------------------------------------------------
| ADMIN AUTH (LOGIN / LOGOUT)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/login', [AuthController::class, 'loginForm']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/logout', [AuthController::class, 'logout']);

});


/*
|--------------------------------------------------------------------------
| ADMIN (PROTECTED)
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->prefix('admin')->group(function () {

    Route::get('/project', [ProjectController::class, 'admin']);
    Route::get('/project/create', [ProjectController::class, 'create']);
    Route::post('/project/store', [ProjectController::class, 'store']);
    Route::get('/project/edit/{id}', [ProjectController::class, 'edit']);
    Route::post('/project/update/{id}', [ProjectController::class, 'update']);
    Route::get('/project/delete/{id}', [ProjectController::class, 'delete']);

});