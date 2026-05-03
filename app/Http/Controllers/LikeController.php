<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Forum;

class LikeController extends Controller
{
    public function toggle($forumId)
    {
        $forum = Forum::findOrFail($forumId);

        $like = Like::where('user_id', auth()->id())
                    ->where('forum_id', $forumId)
                    ->first();

        // kalau sudah like → unlike
        if ($like) {
            $like->delete();

            return back()->with('success', 'Like dibatalkan');
        }

        // kalau belum like → like
        Like::create([
            'user_id' => auth()->id(),
            'forum_id' => $forumId,
        ]);

        return back()->with('success', 'Berhasil like forum');
    }
}
