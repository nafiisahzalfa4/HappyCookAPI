<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Follow;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function index()
    {
        $following = Follow::with('following')
            ->where('follower_id', Auth::id())
            ->paginate(15);

        $followers = Follow::with('follower')
            ->where('following_id', Auth::id())
            ->paginate(15);

        return view('follows.index', compact('following', 'followers'));
    }

    public function toggle(User $user)
    {
        abort_if($user->id === Auth::id(), 422, 'Tidak bisa mengikuti akun sendiri.');

        $follow = Follow::where('follower_id', Auth::id())
            ->where('following_id', $user->id)
            ->first();

        if ($follow) {
            $follow->delete();
            $message = 'Berhasil berhenti mengikuti pengguna.';
        } else {
            Follow::create([
                'follower_id' => Auth::id(),
                'following_id' => $user->id,
            ]);

            $message = 'Berhasil mengikuti pengguna.';
        }

        return back()->with('success', $message);
    }
}
