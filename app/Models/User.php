<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'avatar', 'bio'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Sets mis en favoris
    public function favorites()
    {
        return $this->belongsToMany(LegoSet::class, 'favorites');
    }

    // Sets que l'utilisateur possède
    public function ownedSets()
    {
        return $this->belongsToMany(LegoSet::class, 'owned_sets');
    }

    // Commentaires postés
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Notes données
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // Abonnements (utilisateurs que je suis)
    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id');
    }

    // Abonnés (utilisateurs qui me suivent)
    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id');
    }

    public function isFollowing(User $user): bool
    {
        return $this->following()->where('followed_id', $user->id)->exists();
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=f5c518&color=000&bold=true';
    }
}
