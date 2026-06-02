<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\LegoSet;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Reset des tables (garde les sets LEGO si déjà chargés) ────────
        \Illuminate\Support\Facades\DB::statement('PRAGMA foreign_keys = OFF');
        \App\Models\Comment::truncate();
        \App\Models\Rating::truncate();
        \Illuminate\Support\Facades\DB::table('favorites')->truncate();
        \Illuminate\Support\Facades\DB::table('owned_sets')->truncate();
        \Illuminate\Support\Facades\DB::table('follows')->truncate();
        User::truncate();
        \Illuminate\Support\Facades\DB::statement('PRAGMA foreign_keys = ON');

        // ── Charge les sets depuis le fichier local si la BDD est vide ───
        if (\App\Models\LegoSet::count() === 0) {
            $this->call(LegoSetSeeder::class);
        } else {
            $this->command->info('Sets LEGO déjà en BDD, aucun rechargement nécessaire.');
        }

        // ── Compte de test ──────────────────────────────────────────────
        $testUser = User::factory()->create([
            'name'     => 'Test User',
            'email'    => 'test@example.com',
            'password' => Hash::make('password'),
            'bio'      => 'Fan de LEGO Star Wars depuis toujours !',
        ]);

        // ── 10 utilisateurs aléatoires ──────────────────────────────────
        $users = User::factory(10)->create();
        $users->push($testUser);

        // ── Vérification des sets ───────────────────────────────────────
        $setIds = LegoSet::pluck('id');

        if ($setIds->isEmpty()) {
            $this->command->warn('Aucun set LEGO en BDD. Lance d\'abord la synchronisation API (/catalogue/sync).');
            return;
        }

        $commentExamples = [
            'Superbe set, les détails sont incroyables !',
            'Montage un peu long mais le résultat en vaut la peine.',
            'Parfait pour les fans de Star Wars, je recommande.',
            'Un must-have dans toute collection LEGO.',
            'Les minifigurines sont vraiment bien faites.',
            'Bon rapport qualité/prix pour la taille du set.',
            'Je l\'ai offert en cadeau, il a fait sensation !',
            'Le vaisseau est très fidèle à l\'original.',
            'Légèrement déçu par la solidité de certaines pièces.',
            'Chef-d\'œuvre absolu, j\'adore !',
        ];

        // ── Pour chaque utilisateur ─────────────────────────────────────
        foreach ($users as $user) {

            // Favoris : entre 5 et 15 sets
            $favCount  = rand(5, 15);
            $favIds    = $setIds->random(min($favCount, $setIds->count()));
            $user->favorites()->sync($favIds);

            // Collection "je possède" : entre 2 et 8 sets (sous-ensemble des favoris)
            $ownCount  = rand(2, min(8, $favIds->count()));
            $ownIds    = collect($favIds)->random($ownCount);
            $user->ownedSets()->sync($ownIds);

            // Notes : note chaque favori avec une valeur entre 3 et 5
            foreach ($favIds as $setId) {
                Rating::updateOrCreate(
                    ['user_id' => $user->id, 'lego_set_id' => $setId],
                    ['value'   => rand(3, 5)]
                );
            }

            // Commentaires : 1 à 3 commentaires sur des sets aléatoires
            $commentSets = $setIds->random(rand(1, 3));
            foreach ($commentSets as $setId) {
                Comment::create([
                    'user_id'     => $user->id,
                    'lego_set_id' => $setId,
                    'content'     => $commentExamples[array_rand($commentExamples)],
                ]);
            }
        }

        // ── Follows : chaque user suit 2 à 5 autres users ──────────────
        foreach ($users as $user) {
            $others    = $users->where('id', '!=', $user->id);
            $followCount = rand(2, min(5, $others->count()));
            $toFollow  = $others->random($followCount)->pluck('id');
            $user->following()->syncWithoutDetaching($toFollow);
        }

        $this->command->info('Seeder terminé : ' . $users->count() . ' utilisateurs créés avec favoris, collection, notes, commentaires et abonnements.');
    }
}
