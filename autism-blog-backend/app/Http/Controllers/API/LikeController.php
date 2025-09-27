<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Like;
use App\Models\Blog;

class LikeController extends Controller
{
    // Ajouter ou retirer un like (toggle)
    public function toggle($blog_id)
    {
        $user = Auth::user();

        // Vérifie si l’utilisateur a déjà liké ce blog
        $existing = Like::where('user_id', $user->id)
                        ->where('blog_id', $blog_id)
                        ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['message' => 'Like retiré']);
        } else {
            Like::create([
                'user_id' => $user->id,
                'blog_id' => $blog_id,
            ]);
            return response()->json(['message' => 'Blog liké']);
        }
    }

    // Afficher tous les likes d’un blog (optionnel)
    public function index($blog_id)
    {
        $likes = Like::where('blog_id', $blog_id)->with('user')->get();
        return response()->json($likes);
    }
}