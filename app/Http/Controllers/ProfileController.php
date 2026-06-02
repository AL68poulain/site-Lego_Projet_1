<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        $favorites  = $user->favorites()->paginate(12, ['*'], 'fav_page');
        $ownedSets  = $user->ownedSets()->paginate(12, ['*'], 'own_page');
        $isFollowing = Auth::check() && Auth::id() !== $user->id
            ? Auth::user()->isFollowing($user)
            : false;

        return view('profile.show', compact('user', 'favorites', 'ownedSets', 'isFollowing'));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'bio'    => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            // Supprime l'ancien avatar
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        unset($data['avatar']); // retire si pas de fichier envoyé
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update([
            'name'   => $data['name'],
            'bio'    => $data['bio'] ?? null,
            'avatar' => $request->hasFile('avatar')
                ? $request->file('avatar')->store('avatars', 'public')
                : $user->avatar,
        ]);

        return redirect('/profil/' . $user->id)->with('success', 'Profil mis à jour !');
    }
}
