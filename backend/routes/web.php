<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\MagazineController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::get('/media/{media}/{filename?}', [MediaController::class, 'show'])->name('media.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->name('login.store');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('account', [AccountController::class, 'update'])->name('account.update');
        Route::resource('articles', ArticleController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('pages', PageController::class)->except(['show']);
        Route::resource('events', EventController::class)->except(['show']);
        Route::resource('magazines', MagazineController::class)->except(['show']);
        Route::get('media', [MediaLibraryController::class, 'index'])->name('media.index');
        Route::post('media', [MediaLibraryController::class, 'store'])->name('media.store');
        Route::post('media/inline', [MediaLibraryController::class, 'inlineUpload'])->name('media.inline');
        Route::get('media/{medium}/edit', [MediaLibraryController::class, 'edit'])->name('media.edit');
        Route::put('media/{medium}', [MediaLibraryController::class, 'update'])->name('media.update');
        Route::delete('media/{medium}', [MediaLibraryController::class, 'destroy'])->name('media.destroy');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
        Route::delete('subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');
        Route::middleware('super-admin')->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
        });
    });
});
