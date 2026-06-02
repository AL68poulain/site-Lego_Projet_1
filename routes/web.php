<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LegoSetController;
use App\Http\Controllers\OwnedSetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Catalogue (accessible à tous)
Route::get('/', fn() => redirect('/catalogue'));
Route::get('/catalogue', [LegoSetController::class, 'index'])->name('catalogue');
Route::get('/catalogue/sync', [LegoSetController::class, 'sync'])->name('catalogue.sync')->middleware('auth');
Route::get('/catalogue/{legoSet}', [LegoSetController::class, 'show'])->name('catalogue.show');

// Zone auth uniquement
Route::middleware('auth')->group(function () {
    // Favoris
    Route::get('/favoris', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favoris/{legoSet}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Ma collection
    Route::get('/collection', [OwnedSetController::class, 'index'])->name('owned.index');
    Route::post('/collection/{legoSet}', [OwnedSetController::class, 'toggle'])->name('owned.toggle');

    // Commentaires
    Route::post('/catalogue/{legoSet}/commentaires', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/commentaires/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Notes
    Route::post('/catalogue/{legoSet}/note', [RatingController::class, 'store'])->name('ratings.store');

    // Profil
    Route::get('/profil/modifier', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil/modifier', [ProfileController::class, 'update'])->name('profile.update');

    // Suivre/ne plus suivre
    Route::post('/suivre/{user}', [FollowController::class, 'toggle'])->name('follow.toggle');
});

// Profil public
Route::get('/profil/{user}', [ProfileController::class, 'show'])->name('profile.show');

// Communauté
Route::middleware('auth')->group(function () {
    Route::get('/communaute', [CommunityController::class, 'index'])->name('community.index');
    Route::get('/communaute/{user}', [CommunityController::class, 'show'])->name('community.show');
});
