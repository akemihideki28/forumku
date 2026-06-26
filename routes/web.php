<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BannedController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Semua route yang butuh login & verified
Route::middleware(['auth', 'verified', 'check.banned'])->group(function () {
    // Dashboard - HANYA UNTUK OWNER DAN VIP
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('role:owner,vip');

    // Forum - BISA DIAKSES SEMUA USER YANG LOGIN
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::get('/forum/create', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/forum/{thread}', [ForumController::class, 'show'])->name('forum.show');

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    // Categories
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
    });
    Route::resource('categories', CategoryController::class);

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    });
});

//komentar
Route::post('/threads/{thread}/comments', [CommentController::class, 'store'])
    ->name('comments.store')
    ->middleware('auth');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
    ->name('comments.destroy')
    ->middleware('auth');

//relasi ke profile user
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

Route::middleware('auth')->group(function () {
    Route::post('/users/{user}/sanction', [UserController::class, 'sanction'])->name('users.sanction');
    Route::post('/users/{user}/revoke-sanction', [UserController::class, 'revokeSanction'])->name('users.revoke-sanction');
});

//massage
Route::middleware(['auth'])->group(function () {
    //menampilkan daftar user untuk chat
    Route::get('/chat', [MessageController::class, 'list'])->name('chat.index');
    //menampilkan halaman chat dengan user tertentu
    Route::get('/chat/{user}', [MessageController::class, 'index'])->name('chat.show');
    Route::post('/chat/{user}', [MessageController::class, 'store'])->name('chat.store');
});

//favorite thread
Route::middleware('auth')->group(function () {
    Route::post('/threads/{thread}/favorite', [FavoriteController::class, 'store'])->name('threads.favorite');
    Route::delete('/threads/{thread}/favorite', [FavoriteController::class, 'destroy'])->name('threads.unfavorite');
});

//rute role
Route::get('/owner', function () {
    return 'Halo Owner!';
})->middleware(['auth', 'role:owner']);

Route::get('/vip', function () {
    return 'Halo VIP!';
})->middleware(['auth', 'role:vip']);

Route::get('/member', function () {
    return 'Halo Member!';
})->middleware(['auth', 'role:member']);

//banned user
Route::get('/banned', [BannedController::class, 'show'])
    ->name('banned.show')
    ->middleware('auth');



require __DIR__.'/auth.php';