<?php

namespace App\Http\Controllers;
use App\Models\Forum;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index()
    {
            $forums = Forum::with([
            'user',
            'comments.user',
            'likes'
        ])->latest()->get();

        return view('alumni.forum.index', compact('forums'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required'
        ]);

        Forum::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content
        ]);

        return back()->with('success', 'Forum berhasil dibuat');
    }
    public function show($id)
{
    $forum = Forum::with('user', 'comments.user')->findOrFail($id);

    return view('forum.show', compact('forum'));
}
}
