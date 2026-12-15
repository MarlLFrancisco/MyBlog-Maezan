<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Requests\Blogrequest;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Status;
use App\Models\User;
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

    // Create user
    public function showCreateUser()
    {
        Log::info("===== inside Create User Page =====");

        $statuses = Status::all();

        return view('user.userform', compact('statuses'));
    }

    public function addUser(UserRequest $request)
    {
        Log::info("===== called addUser() =====");

        $validated = $request->validated();

        $User = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'status_id' => $validated['status_id'],
        ]);
        return redirect()->route('users.show')->with('success', "User {$User->name} added!");
    }

    // Edit user
    public function showEditUser($id)
    {
        Log::info("===== inside Edit User Page =====");

        $user = User::findOrFail($id);
        $statuses = Status::all();

        return view('user.userform', compact('user', 'statuses'));
    }

    public function updateUser(UserRequest $request, $id)
    {
        $User = User::findOrFail($id);

        $User->update($request->validated());

        return redirect()->route('users.show')->with('success', "User {$User->name} updated!");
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
        $Categories = Category::all();
        $tags = DB::table('tags')->orderBy('name')->get(); // or Tag::orderBy('name')->get()
        $selectedTagIds = collect(old('tags', []))->map(fn($id) => (int) $id)->all();

        return view('user.newblog', compact('Users', 'Categories', 'tags', 'selectedTagIds'));
    }

    public function addNewBlog(Blogrequest $request)
    {
        Log::info('===== called addBlog() =====');

        $validated = $request->validated();

        $cleanBody = strip_tags(
            $validated['input_body'],
            '<p><br><strong><b><em><i><s><del><a><h1><h2><h3><h4><h5><h6><blockquote><ul><ol><li>'
        );

        $blogId = (int) $validated['input_author'];

        $tagIds = collect($validated['tags'] ?? [])
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        DB::transaction(function () use ($validated, $cleanBody, $blogId, $tagIds) {
            DB::table('blogs')->insert([
                'user_id'     => $blogId,
                'category_id' => $validated['input_cat'] ?? null,
                'title'       => $validated['input_title'],
                'description' => $validated['input_description'] ?? null,
                'body'        => $cleanBody,
                'created_at'  => now()->toDateString(),
                'updated_at'  => now()->toDateString(),
            ]);

            DB::table('blog_tag')->where('blog_id', $blogId)->delete();

            if (!empty($tagIds)) {
                $pivotRows = array_map(fn($tagId) => [
                    'blog_id' => $blogId,
                    'tag_id'  => $tagId,
                ], $tagIds);

                DB::table('blog_tag')->insert($pivotRows);
            }
        });

        return redirect()->route('blogs.show')->with('success', 'Blog published!');
    }


    // BLOGS ----------------------------------------------
    public function showBlogs(Request $request)
    {
        Log::info("===== inside Blogs Page =====");

        $query = Blog::with(['user', 'category']);

        $query->when($request->filled('q'), function ($q) use ($request) {
            $escaped = addcslashes((string) $request->input('q'), '%_\\');
            $search = '%' . $escaped . '%';

            $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('body', 'like', $search);
            });
        });

        $query->when($request->filled('author'), function ($q) use ($request) {
            $q->where('user_id', (int) $request->input('author'));
        });

        $query->when($request->filled('category'), function ($q) use ($request) {
            $q->where('category_id', (int) $request->input('category'));
        });

        // If `blogs` has no `created_at` column, change latest() to latest('user_id')
        $Blogs = $query->latest()->paginate(9)->withQueryString();
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('user.blogs', compact('Blogs', 'users', 'categories'));
    }


    public function deleteBlog($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('blogs.show')->with('success', "Ang blog na '{$blog->title}' ay nalipat na sa Trash!");
    }

    // EDIT BLOG ------------------------------------------
    public function showEditBlog($id)
    {
        Log::info("===== inside Edit Blog Page, ID = {$id} =====");

        $blog = Blog::with('tags')->findOrFail($id);
        $Users = User::whereNull('deleted_at')->orderBy('name')->get();
        $Categories = Category::orderBy('name')->get();
        $tags = DB::table('tags')->orderBy('name')->get();

        $blogKey = $blog->user_id ?? $blog->id;
        $attachedIds = DB::table('blog_tag')
            ->where('blog_id', $blogKey)
            ->pluck('tag_id')
            ->all();

        $selectedTagIds = collect(old('tags', $attachedIds))
            ->map(fn($tagId) => (int) $tagId)
            ->all();

        return view('user.editblog', compact('blog', 'Users', 'Categories', 'tags', 'selectedTagIds'));
    }


    public function updateBlog(Blogrequest $request, $id)
    {
        $validated = $request->validated();

        $blog = Blog::findOrFail($id);

        $cleanBody = strip_tags(
            $validated['input_body'],
            '<p><br><strong><b><em><i><s><del><a><h1><h2><h3><h4><h5><h6><blockquote><ul><ol><li>'
        );

        $blogKey = (int) $blog->getKey();
        $newUserId = (int) ($validated['input_author'] ?? $blogKey);

        $tagIds = collect($validated['tags'] ?? $request->input('tags', []))
            ->map(fn($tagId) => (int) $tagId)
            ->unique()
            ->values()
            ->all();

        DB::transaction(function () use ($validated, $cleanBody, $blogKey, $newUserId, $tagIds) {
            DB::table('blogs')
                ->where('user_id', $blogKey)
                ->update([
                    'user_id'     => $newUserId,
                    'category_id' => $validated['input_cat'] ?? null,
                    'title'       => $validated['input_title'],
                    'description' => $validated['input_description'] ?? null,
                    'body'        => $cleanBody,
                    'updated_at'  => now()->toDateString(),
                ]);

            DB::table('blog_tag')->where('blog_id', $newUserId)->delete();

            if (!empty($tagIds)) {
                $pivotRows = array_map(fn($tagId) => [
                    'blog_id' => $newUserId,
                    'tag_id'  => $tagId,
                ], $tagIds);

                DB::table('blog_tag')->insert($pivotRows);
            }
        });

        return redirect()->route('blogs.show')->with('success', 'Blog updated!');
    }

    // Blog Details ------------------
    public function showBlogDetails($id)
    {
        Log::info("===== inside Blog, ID = " . $id . " =====");

        $Blogs = Blog::with(['user', 'category', 'tags', 'comment.user'])->findOrFail($id);

        $users = User::all();

        return view('user.blogdetails', compact('Blogs', 'users'));
    }

    public function addComment(Request $request, $id)
    {
        Log::info("===== called addComment() =====");

        $validated = $request->validate(
            // 1st array: Validation rules (keys must match HTML name="...")
            [
                'input_commenter' => ['required'],
                'input_text'      => ['required', 'max:1000'],
            ],
            // 2nd array: Custom error messages
            [
                'input_commenter.required' => 'Please select who is commenting.',
                'input_text.required'      => 'You cannot post an empty comment.',
                'input_text.max'           => 'Your comment is too long (maximum of 1000 characters).',
            ]
        );

        Comment::create([
            'blog_id' => $id,
            'user_id' => $validated['input_commenter'],
            'text'    => $validated['input_text'],
        ]);

        return redirect()->back()->with('success', 'Comment posted successfully!');
    }

    public function deleteComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }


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

        return redirect()->route('trash.show')->with('success', "Na-delete na ang user permanently!");;
    }

    public function forceDeleteBlog($id)
    {
        $blog = Blog::withTrashed()->findOrFail($id);
        $blog->forceDelete();

        return redirect()->route('trash.show')->with('success', "Na-delete na ang blog permanently!");
    }
}
