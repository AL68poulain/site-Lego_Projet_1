<?php

namespace App\Http\Controllers;

use App\Models\LegoSet;
use Illuminate\Support\Facades\Auth;

class OwnedSetController extends Controller
{
    public function toggle(LegoSet $legoSet)
    {
        $user = Auth::user();

        if ($user->ownedSets()->where('lego_sets.id', $legoSet->id)->exists()) {
            $user->ownedSets()->detach($legoSet->id);
            $message = 'Retiré de ta collection.';
        } else {
            $user->ownedSets()->attach($legoSet->id);
            $message = 'Ajouté à ta collection !';
        }

        return back()->with('success', $message);
    }

    public function index()
    {
        $ownedSets = Auth::user()->ownedSets()->paginate(24);
        return view('owned.index', compact('ownedSets'));
    }
}
