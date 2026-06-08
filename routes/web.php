<?php

use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Swapped ->get() for ->paginate(7)
    $posts = Post::with('author')
        ->where('is_published', true)
        ->latest()
        ->paginate(7); 

    return view('home', compact('posts'));
});

Route::get('/posts/{post}', function (Post $post) {
    // Security check: If someone tries to guess the URL of an unpublished draft, block them
    if (!$post->is_published) {
        abort(404);
    }

    // Load the author relationship cleanly
    $post->load('author');

    return view('post', compact('post'));
});