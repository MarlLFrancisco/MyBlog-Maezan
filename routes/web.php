<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('blogs.show')
        : redirect()->route('users.show');
})->name('landing');

// ASSIGNMENT 2 ----------------------------------------------------------------------------
// Look for UserController.php 
Route::group(['prefix' => '/myblog'], function () {
    Route::get('/users', [UserController::class, 'showUsers'])->name('users.show');
    Route::delete('/users/{id}', [UserController::class, 'deleteUser'])->name('users.delete');

    // Create User
    Route::get('/users/create', [UserController::class, 'showCreateUser'])->name('user.create.show');
    Route::post('/users', [UserController::class, 'addUser'])->name('user.submit');

    // Edit User 
    Route::get('/users/{id}/edit', [UserController::class, 'showEditUser'])->name('user.edit.show');
    Route::put('/users/{id}', [UserController::class, 'updateUser'])->name('user.update');

    // NEW BLOG -------------------------------------------
    Route::get('/newblog', [UserController::class, 'showNewBlog'])->name('newblog.show');
    Route::post('/newblog', [UserController::class, 'addNewBlog'])->name('newblog.submit');

    // EDIT BLOG ------------------------------------------
    Route::get('/blogs/{id}/edit', [UserController::class, 'showEditBlog'])->name('blog.edit.show');
    Route::put('/blogs/{id}', [UserController::class, 'updateBlog'])->name('blog.update');

    // BLOGS ----------------------------------------------
    Route::get('/blogs', [UserController::class, 'showBlogs'])->name('blogs.show');
    Route::delete('/blogs/{id}', [UserController::class, 'deleteBlog'])->name('blogs.delete');

    // blogs details
    Route::get('/blogs/{id}', [UserController::class, 'showBlogDetails'])->name('blog.details.show');
    Route::post('/blogs/{id}', [UserController::class, 'addComment'])->name('comment.submit');
    Route::delete('/comments/{id}', [UserController::class, 'deleteComment'])->name('comments.delete');


    Route::get('/blogs', [UserController::class, 'showBlogs'])->name('blogs.show');
    Route::delete('blogs/{id}', [UserController::class, 'deleteBlog'])->name('blogs.delete');

    Route::get('/trash', [UserController::class, 'showTrash'])->name('trash.show');
    Route::get('/trash/restore-user/{id}', [UserController::class, 'restoreUser'])->name('trash.restoreUser');
    Route::get('/trash/restore-blog/{id}', [UserController::class, 'restoreBlog'])->name('trash.restoreBlog');
    Route::delete('/trash/forceDeleteUser/{id}', [UserController::class, 'forceDeleteUser'])->name('trash.forceDeleteUser');
    Route::delete('/trash/forceDeleteBlog/{id}', [UserController::class, 'forceDeleteBlog'])->name('trash.forceDeleteBlog');
});
