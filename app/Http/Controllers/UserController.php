<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use App\Models\status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    // USERS ----------------------------------------------
    public function showUsers(Request $request)
    {
        Log::info("===== inside Users Page =====");

        $q = trim((string) $request->query('q', ''));
        $statusId = $request->query('status');

        $Users = User::with('status')
            ->withCount('blog')
            ->when($q !== '', function ($query) use ($q) {
                $term = '%' . mb_strtolower($q) . '%';

                $query->where(function ($subQuery) use ($term) {
                    $subQuery->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$term]);
                });
            })
            ->when($request->filled('status'), function ($query) use ($statusId) {
                $query->where('status_id', $statusId);
            })
            ->orderBy('name')
            ->get();

        $status = Status::all();

        return view('user.users', compact('Users', 'status'));
    }

    public function addUsers(Request $request)
    {
        Log::info("===== called addUser() =====");

        $User = User::create([
            'name' => $request->input('input_name'),
            'email' => $request->input('e_mail'),
        ]);

        return redirect()->route('users.show')->with('success', "User {$User->name} Saved!");
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.show')->with('success', "Si {$user->name} ay nalipat na sa Trash!");
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }


    // NEW BLOG -------------------------------------------
    public function showNewBlog()
    {
        Log::info("===== inside Create Page =====");

        $Users = User::with('blog')->get();

        return view('user.newblog', compact('Users'));
    }

    public function addNewBlog(Request $request)
    {
        Log::info("===== called addBlog() =====");

        $validated = $request->validate([
            'input_author' => ['required', 'integer', 'exists:users,id'],
            'input_title' => ['required', 'string', 'max:255'],
            'input_description' => ['nullable', 'string'],
            'input_body' => ['required', 'string'],
        ]);

        Blog::create([
            'user_id' => $validated['input_author'],
            'title' => $validated['input_title'],
            'description' => $validated['input_description'] ?? null,
            'body' => $validated['input_body'],
        ]);
        return redirect()->route('blogs.show');
    }


    // BLOGS ----------------------------------------------
    public function showBlogs()
    {
        Log::info("===== inside Blogs Page =====");

        $Blogs = Blog::with('User')->get();

        return view('user.blogs', compact('Blogs'));
    }


    public function deleteBlog($id)
    {
        $blog = Blog::findOrFail($id);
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
    public function showTrash()
    {
        Log::info('===== inside Trash =====');
        $deletedUsers = User::onlyTrashed()->get();
        $deletedBlogs = Blog::onlyTrashed()->with('User')->get();

        return view('user.trash', compact('deletedUsers', 'deletedBlogs'));
    }
    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('trash.show')->with('success', "Ang '{$user->name}' ay na-restore na!");
    }

    public function restoreBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        return redirect()->route('trash.show')->with('success', "Ang '{$blog->title}' ay na-restore na!");
    }

    public function forceDeleteUser($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->route('trash.show');
    }

    public function forceDeleteBlog($id)
    {
        $blog = Blog::withTrashed()->findOrFail($id);
        $blog->forceDelete();

        return redirect()->route('trash.show');
    }
}
