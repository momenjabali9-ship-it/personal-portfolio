<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __invoke(Post $post): View
    {
        abort_unless($post->is_published, 404);

        return view('post', compact('post'));
    }
}
