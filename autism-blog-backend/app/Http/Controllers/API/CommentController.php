<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;
use App\Models\Blog;

class CommentController extends Controller
{
    // Voir tous les commentaires d’un blog (optionnel)
    public function index($blog_id)
    {
        $comments = Comment::where('blog_id', $blog_id)
            ->with('user')
            ->latest()
            ->get();

        return response()->json($comments);
    }

    // Ajouter un commentaire
    public function store(Request $request, $blog_id)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'blog_id' => $blog_id,
            'content' => $request->content,
        ]);

        return response()->json($comment, 201);
    }

    // Voir un seul commentaire
    public function show($id)
    {
        $comment = Comment::with('user')->findOrFail($id);
        return response()->json($comment);
    }

    // Modifier un commentaire
    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $comment->update($request->only('content'));
        return response()->json($comment);
    }

    // Supprimer un commentaire
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $comment->delete();
        return response()->json(['message' => 'Commentaire supprimé']);
    }
}
