<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    // USERS ----------------------------------------------
    public function showUsers() {
        Log::info("===== inside Users Page =====");

        $Users = User::withCount('blog')->orderBy('name')->get();

        return view('user.users', compact('Users'));
    }

    public function addUsers(Request $request) {
        Log::info("===== called addUser() =====");
       
        $User = User::create([
            'name' => $request->input('input_name'),
            'email' => $request->input('e_mail'),
        ]);

        return redirect()->route('users.show')->with('success', "User {$User->name} Saved!");
    }


    // NEW BLOG -------------------------------------------
    public function showNewBlog() {
        Log::info("===== inside Create Page =====");

        $Users = User::with('blog')->get();

        return view('user.newblog', compact('Users'));
    }

    public function addNewBlog(Request $request) {
        Log::info("===== called addBlog() =====");

        Blog::create ([
            'User_id' => $request->input('input_author'),
            'title' => $request->input('input_title'),
            'description' => $request->input('input_description'),
            'body' => $request->input('input_body')
        ]);

        return redirect()->route('blogs.show');
    }


    // BLOGS ----------------------------------------------
    public function showBlogs() {
        Log::info("===== inside Blogs Page =====");

        $Blogs = Blog::with('User')->get();

        return view('user.blogs', compact('Blogs'));
    }

    public function showBlogDetails($id) {
        Log::info("===== inside Blog ID = " . $id . " =====");

        $Blogs = Blog::findOrFail($id);

        return view('user.blogdetails', compact('Blogs'));
    }
    
    // TRASH ----------------------------------------------
    public function showTrash() {
        Log::info('===== inside Trash =====');
        return view('user.trash');
    }
}
