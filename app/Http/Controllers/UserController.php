<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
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

    public function deleteUser($id){
        $user=User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.show')->with('success', "Si {$user->name} ay nalipat na sa Trash!");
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
            'user_id' => $request->input('input_author'),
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

    public function deleteBlog($id){
        Log::info("===== inside Delete Blog ID = " . $id . " =====");

        $blog=Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('blogs.show')->with('success', "Ang blog na '{$blog->title}' ay nalipat na sa Trash!");
    }

    // Blog Details ------------------
    public function showBlogDetails($id) {
        Log::info("===== inside Blog, ID = " . $id . " =====");

        $Blogs = Blog::with(['user', 'category', 'tags', 'comment.user'])->findOrFail($id);

        $users = User::all();

        return view('user.blogdetails', compact('Blogs', 'users'));
    }

    public function addComment(Request $request, $id){
        Log::info("===== called addComment() =====");

        Comment::create ([
            'blog_id' => $id,
            'user_id' => $request->input('input_commenter'),
            'text' => $request->input('input_text')
        ]);

        return redirect()->back();
    }

    public function deleteComment($id){
        $comment = Comment::findOrFail($id);
        $comment->delete();
        
        return back()->with('success', 'Comment deleted successfully!');
    }

    //  Ezekiel, pwede mo to gamitin sa create/edit blog (kaya mo na yan)
    //     $blog = Blog::create([
    //         'user_id'     => $request->user_id,
    //         'category_id' => $request->category_id, // can be null
    //         'title'       => $request->title,
    //         'body'        => $request->body,
    //     ]);

    //     // Attach selected tags to the pivot table (e.g., from checkboxes or multi-select)
    //     if ($request->has('tags')) {
    //         $blog->tags()->attach($request->tags); // expects an array of tag IDs like [1, 3]
    //     }

    //     return redirect()->route('blogs.index');


    
    // TRASH ----------------------------------------------
    public function showTrash() {
        Log::info('===== inside Trash =====');
        $deletedUsers=User::onlyTrashed()->get();
        $deletedBlogs=Blog::onlyTrashed()->with('User')->get();
        
        return view('user.trash', compact('deletedUsers', 'deletedBlogs'));
    }
    public function restoreUser($id){
        $user=User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('trash.show')->with('success', "Ang '{$user->name}' ay na-restore na!");
    }

    public function restoreBlog($id){
        $blog=Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        return redirect()->route('trash.show')->with('success', "Ang '{$blog->title}' ay na-restore na!");
    }

    public function forceDeleteUser($id){
        $user = User::withTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->route('trash.show');
    }

    public function forceDeleteBlog($id){
        $blog = Blog::withTrashed()->findOrFail($id);
        $blog->forceDelete();

        return redirect()->route('trash.show');
    }
}
