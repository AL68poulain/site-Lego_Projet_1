<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function toggle(User $user)
    {
        $me = Auth::user();

        if ($me->id === $user->id) {
            return back();
        }

        if ($me->isFollowing($user)) {
            $me->following()->detach($user->id);
            $message = 'Tu ne suis plus ' . $user->name;
        } else {
            $me->following()->attach($user->id);
            $message = 'Tu suis maintenant ' . $user->name . ' !';
        }

        return back()->with('success', $message);
    }
}
