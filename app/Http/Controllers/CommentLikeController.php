<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentLikeController extends Controller
{
    public function toggle(Comment $comment)
    {
        $like = $comment->likes()
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            $message = 'Like dibatalkan.';
        } else {
            $comment->likes()->create([
                'user_id' => Auth::id(),
            ]);
            $message = 'Komentar disukai.';
        }

        return back()->with('success', $message);
    }
}
