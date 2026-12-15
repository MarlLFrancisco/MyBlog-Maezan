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

    public function deleteBlog($id){
        $blog=Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('blogs.show')->with('success', "Ang blog na '{$blog->title}' ay nalipat na sa Trash!");
    }

    /*PA COMMENT OUT NALANG KAPAG NAKAGAWA NA FOR COMMENTS(PATI MODEL)
    public function deleteComment($id){
        $comment = Comment::findOrFail($id);
        $comment->delete();
        
        return back()->with('success', 'Comment deleted successfully!');}
    */

    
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
