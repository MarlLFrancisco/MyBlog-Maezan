<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ASSIGNMENT 2 ===========================================
// Look for UserController.php 
Route::group(['prefix' => '/myblog'], function() {
    // USERS ----------------------------------------------
    Route::get('/users', [UserController::class, 'showUsers'])->name('users.show');
    Route::post('/users', [UserController::class, 'addUsers'])->name('users.submit');
    Route::get('/users/edit/{id}', [UserController::class, 'editUserView'])->name('users.edit');

    Route::delete('/users/{id}', [UserController::class, 'deleteUser'])->name('users.delete');

    // NEW BLOG -------------------------------------------
    Route::get('/newblog', [UserController::class, 'showNewBlog'])->name('newblog.show');
    Route::post('/newblog', [UserController::class, 'addNewBlog'])->name('newblog.submit');

<<<<<<< Updated upstream
    // BLOGS ----------------------------------------------
=======
    //PARA TO SA DELETE SA BLOG DETAILSSS DELETE COMMENT, PACOMMENT OUT NALANG PAG OKI NA THANK U
    Route::delete('/comments/{id}', [UserController::class, 'deleteComment'])->name('comments.delete');
    
>>>>>>> Stashed changes
    Route::get('/blogs', [UserController::class, 'showBlogs'])->name('blogs.show');
    Route::delete('blogs/{id}', [UserController::class, 'deleteBlog'])->name('blogs.delete');
    // blogs details
    Route::get('/blogs/{id}', [UserController::class, 'showBlogDetails'])->name('blog.details.show');
    Route::post('/blogs/{id}', [UserController::class, 'addComment'])->name('comment.submit');
    Route::delete('/comments/{id}', [UserController::class, 'deleteComment'])->name('comments.delete');
    

    // TRASH ---------------------------------------------
    Route::get('/trash', [UserController::class, 'showTrash'])->name('trash.show');
    Route::get('/trash/restore-user/{id}', [UserController::class, 'restoreUser'])->name('trash.restoreUser');
    Route::get('/trash/restore-blog/{id}', [UserController::class, 'restoreBlog'])->name('trash.restoreBlog');
    Route::delete('/trash/forceDeleteUser/{id}', [UserController::class, 'forceDeleteUser'])->name('trash.forceDeleteUser');
    Route::delete('/trash/forceDeleteBlog/{id}', [UserController::class, 'forceDeleteBlog'])->name('trash.forceDeleteBlog');
});

