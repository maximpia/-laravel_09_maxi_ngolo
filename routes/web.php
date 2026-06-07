<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;

// ============ PUBLIC ROUTES ============
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/articoli', [PublicController::class, 'posts'])->name('posts');
Route::get('/articoli/categoria/{category}', [PublicController::class, 'postsByCategory'])
    ->name('posts.category');
Route::get('/articoli/{slug}', [PublicController::class, 'postShow'])->name('posts.show');
Route::get('/ricerca', [PublicController::class, 'search'])->name('search');

// Contact
Route::get('/contatti', [PublicController::class, 'contact'])->name('contact');
Route::post('/contatti', [PublicController::class, 'contactStore'])->name('contact.store');

// Comments
Route::post('/articoli/{post}/commenti', [PublicController::class, 'commentStore'])
    ->name('comments.store');

// ============ ADMIN ROUTES (LATER WITH AUTH) ============
Route::prefix('admin')->name('admin.')->group(function () {
    // Posts
    Route::resource('posts', PostController::class);
    Route::post('posts/{post}/publish', [PostController::class, 'publish'])->name('posts.publish');
    Route::post('posts/{post}/unpublish', [PostController::class, 'unpublish'])->name('posts.unpublish');

    // Comments
    Route::resource('comments', CommentController::class, ['only' => ['index', 'destroy']]);
    Route::post('comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::post('comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');

    // Contacts
    Route::resource('contacts', ContactController::class, ['only' => ['index', 'show', 'destroy']]);
});
