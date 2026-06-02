<?php

namespace App\Http\Controllers;

use App\Models\LegoSet;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CommunityController extends Controller
{
    public function index()
    {
        $users = User::withCount('favorites')
            ->orderByDesc('favorites_count')
            ->paginate(20);

        // Top 10 sets les plus mis en favoris
        $topSets = LegoSet::withCount('favoritedBy')
            ->orderByDesc('favorited_by_count')
            ->take(10)
            ->get();

        return view('community.index', compact('users', 'topSets'));
    }

    public function show(User $user)
    {
        $favorites  = $user->favorites()->paginate(24, ['*'], 'fav_page');
        $ownedSets  = $user->ownedSets()->paginate(24, ['*'], 'own_page');

        $isFollowing = Auth::check() && Auth::id() !== $user->id
            ? Auth::user()->isFollowing($user)
            : false;

        return view('community.show', compact('user', 'favorites', 'ownedSets', 'isFollowing'));
    }
}
