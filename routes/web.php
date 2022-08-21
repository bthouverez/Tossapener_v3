<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MembersController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::resource('members', MembersController::class)->middleware('auth');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


// Disable some JetStream routes
Route::get('/register', function() {
    return redirect('/login');
});
Route::post('/register', function() {
    return redirect('/login');
});
//Route::get('/user/profile', function() {
//    return redirect('/dashboard');
//});
//Route::post('/user/profile', function() {
//    return redirect('/dashboard');
//});
//
//Route::get('/profile', function() {
//    return redirect('/dashboard');
//});
