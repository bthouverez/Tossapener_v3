<?php

use App\Models\User;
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


if(env('app_env') == 'local') {
    auth()->login(User::find(1));
}


Route::get('test', function() {
    $f = Faker\Factory::create();
    $n = [];
    for($ii = 0; $ii < 25; $ii++) {
        $name = $f->unique()->firstname;
        echo $name."<br>";
    }
});

Route::get('/', function () {
    if(env('APP_DEMO')) {
        auth()->login(User::first());
        return redirect('/dashboard');
    }
    return view('welcome');
})->name('welcome');




Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    if(!env('APP_DEMO')) {
        Route::get('/cousinades', function () {
            return view('cousinades');
        })->name('cousinades');
    }
    Route::resource('members', MembersController::class);
});

if(env('APP_ENV') == 'local') {
    Route::get('/test', function () {
        $notif = \App\Models\BirthdayNotification::first();

        if($notif->birthdays()->count()) {
            Illuminate\Support\Facades\Mail::to($notif->user)
                ->send(new App\Mail\BirthdayNotifications($notif));
        }
        return new App\Mail\BirthdayNotifications($notif);
    })->name('test');
}
