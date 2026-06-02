<?php

namespace App\Http\Controllers;

use App\Models\LegoSet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Auth::user()->favorites()->paginate(24);
        return view('favorites.index', compact('favorites'));
    }

    public function toggle(LegoSet $legoSet)
    {
        $user = Auth::user();

        if ($user->favorites()->where('lego_sets.id', $legoSet->id)->exists()) {
            $user->favorites()->detach($legoSet->id);
            $action = 'removed';
        } else {
            $user->favorites()->attach($legoSet->id);
            $action = 'added';
        }

        if (request()->expectsJson()) {
            return response()->json(['action' => $action]);
        }

        return back()->with('success', $action === 'added' ? 'Ajouté aux favoris !' : 'Retiré des favoris.');
    }
}
