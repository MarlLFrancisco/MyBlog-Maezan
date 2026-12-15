<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ASSIGNMENT 2 ----------------------------------------------------------------------------
// Look for UserController.php 
Route::group(['prefix' => '/myblog'], function() {
    Route::get('/users', [UserController::class, 'showUsers'])->name('users.show');
    Route::post('/users', [UserController::class, 'addUsers'])->name('users.submit');

    Route::get('/newblog', [UserController::class, 'showNewBlog'])->name('newblog.show');
    Route::post('/newblog', [UserController::class, 'addNewBlog'])->name('newblog.submit');

   

    // MIDTERMS (CONT.)
    Route::get('/blogs', [UserController::class, 'showBlogs'])->name('blogs.show');
    Route::get('/blogs/{id}', [UserController::class, 'showBlogDetails'])->name('blog.details.show');

    Route::get('/trash', [UserController::class, 'showTrash'])->name('trash.show');
});

