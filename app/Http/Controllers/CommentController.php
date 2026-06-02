<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\LegoSet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, LegoSet $legoSet)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'user_id'     => Auth::id(),
            'lego_set_id' => $legoSet->id,
            'content'     => $request->content,
        ]);

        return back()->with('success', 'Commentaire ajouté !');
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        $comment->delete();
        return back()->with('success', 'Commentaire supprimé.');
    }
}
