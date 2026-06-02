<?php

namespace Database\Seeders;

use App\Models\LegoSet;
use Illuminate\Database\Seeder;

class LegoSetSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/lego_sets.json');

        if (!file_exists($path)) {
            $this->command->error('Fichier lego_sets.json introuvable dans database/data/');
            return;
        }

        $sets = json_decode(file_get_contents($path), true);

        foreach ($sets as $set) {
            LegoSet::updateOrCreate(
                ['set_num' => $set['set_num']],
                [
                    'name'      => $set['name'],
                    'year'      => $set['year'],
                    'num_parts' => $set['num_parts'],
                    'theme'     => $set['theme'] ?? 'Star Wars',
                    'sub_theme' => $set['sub_theme'] ?? null,
                    'image_url' => $set['image_url'] ?? null,
                ]
            );
        }

        $this->command->info(count($sets) . ' sets LEGO chargés depuis le fichier local.');
    }
}
