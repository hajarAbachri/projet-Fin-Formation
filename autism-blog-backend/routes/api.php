<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\LikeController;
use App\Http\Controllers\API\BlogController;
use App\Http\Controllers\API\CommentController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

//BlogController
Route::middleware('auth:sanctum')->get('/my-blogs', [BlogController::class, 'myBlogs']);

// 🟢 Routes publiques 
Route::get('/blogs', [BlogController::class, 'index']);        
Route::get('/blogs/{id}', [BlogController::class, 'show']);    

// 🔐 Routes (auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/blogs', [BlogController::class, 'store']);       //tester     
    Route::put('/blogs/{id}', [BlogController::class, 'update']); 
    Route::delete('/blogs/{id}', [BlogController::class, 'destroy']);   
});
require __DIR__.'/auth.php';

//CommentController
// Voir tous les commentaires d’un blog
Route::get('/blogs/{blog_id}/comments', [CommentController::class, 'index']);
Route::get('/comments/{id}', [CommentController::class, 'show']);

// Routes protégées
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/blogs/{blog_id}/comments', [CommentController::class, 'store']);
    Route::put('/comments/{id}', [CommentController::class, 'update']);
    Route::delete('/comments/{id}', [CommentController::class, 'destroy']);
});



// Voir les likes d’un blog (optionnel)
Route::get('/blogs/{blog_id}/likes', [LikeController::class, 'index']);

// Ajouter ou retirer un like (nécessite authentification)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/blogs/{blog_id}/like', [LikeController::class, 'toggle']);
});
