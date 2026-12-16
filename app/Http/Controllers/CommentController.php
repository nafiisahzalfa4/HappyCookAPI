<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Recipe $recipe)
    {
        $data = $request->validate([
            'comment' => 'required|string|max:2000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        if (!empty($data['parent_id'])) {
            $parent = Comment::findOrFail($data['parent_id']);

            abort_unless(
                $parent->recipe_id === $recipe->id &&
                $parent->parent_id === null,
                422
            );
        }

        $recipe->comments()->create([
            'user_id' => Auth::id(),
            'parent_id' => $data['parent_id'] ?? null,
            'comment' => $data['comment'],
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    public function update(Request $request, Comment $comment)
    {
        abort_unless($comment->user_id === Auth::id(), 403);

        $data = $request->validate([
            'comment' => 'required|string|max:2000',
        ]);

        $comment->update($data);

        return back()->with('success', 'Komentar berhasil diperbarui.');
    }

    public function destroy(Comment $comment)
    {
        abort_unless($comment->user_id === Auth::id(), 403);

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
