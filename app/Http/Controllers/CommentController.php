<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, $forumId)
{
    $request->validate([
        'content' => 'required'
    ]);

    Comment::create([
        'forum_id' => $forumId,
        'user_id' => auth()->id(),
        'content' => $request->content
    ]);

    return back();
}
}
