<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ShortUrlController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. トップページのリダイレクト
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('short-urls.index');
    }
    return view('welcome');
});

// 2. 短縮URLのリダイレクト（ログイン不要なのでグループの外に置く）
Route::get('/s/{short_code}', RedirectController::class);

// 3. 認証が必要なルート
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Resourceルート（namesなどのオプションを一旦消してシンプルにします）
    Route::resource('short-urls', ShortUrlController::class);

    // プロフィール管理
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';