<?php

namespace App\Http\Controllers;

use App\Models\LegoSet;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request, LegoSet $legoSet)
    {
        $request->validate([
            'value' => 'required|integer|min:1|max:5',
        ]);

        Rating::updateOrCreate(
            ['user_id' => Auth::id(), 'lego_set_id' => $legoSet->id],
            ['value'   => $request->value]
        );

        return back()->with('success', 'Note enregistrée !');
    }
}
