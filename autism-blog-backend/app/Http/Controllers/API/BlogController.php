<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Blog;

class BlogController extends Controller
{
    
    public function index()
    {
        $blogs = Blog::with('user')->latest()->get();
        return response()->json($blogs);
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $blog = Blog::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json($blog, 201);
    }

    
    public function show(string $id)
    {
        $blog = Blog::with('user', 'comments.user', 'likes')->findOrFail($id);
        return response()->json($blog);
    }

    
    public function update(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $blog->update($request->only(['title', 'content']));
        return response()->json($blog);
    }

    
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $blog->delete();
        return response()->json(['message' => 'Blog supprimé']);
    }
    public function myBlogs()
{
    $user = Auth::user();

    $blogs = Blog::with('comments', 'likes')
        ->where('user_id', $user->id)
        ->latest()
        ->get();

    return response()->json($blogs);
}
}
