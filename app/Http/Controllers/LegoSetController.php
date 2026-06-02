<?php

namespace App\Http\Controllers;

use App\Models\LegoSet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class LegoSetController extends Controller
{
    private string $apiKey;
    private string $apiBase = 'https://rebrickable.com/api/v3/lego';

    public function __construct()
    {
        $this->apiKey = config('services.rebrickable.key', '');
    }

    public function index(Request $request)
    {
        // Charge tous les sets si la BDD est vide
        if (LegoSet::count() === 0 && $this->apiKey) {
            $this->fetchAllSets();
        }

        $search    = $request->get('search', '');
        $yearMin   = $request->get('year_min', '');
        $yearMax   = $request->get('year_max', '');
        $partsMin  = $request->get('parts_min', '');
        $partsMax  = $request->get('parts_max', '');
        $subTheme  = $request->get('sub_theme', '');
        $sort      = $request->get('sort', 'year_desc');

        $query = LegoSet::withCount('favoritedBy');

        // Recherche texte
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('set_num', 'like', "%{$search}%");
            });
        }

        // Filtres année
        if ($yearMin) $query->where('year', '>=', $yearMin);
        if ($yearMax) $query->where('year', '<=', $yearMax);

        // Filtres pièces
        if ($partsMin) $query->where('num_parts', '>=', $partsMin);
        if ($partsMax) $query->where('num_parts', '<=', $partsMax);

        // Filtre sous-thème
        if ($subTheme) $query->where('sub_theme', $subTheme);

        // Tri
        match ($sort) {
            'year_asc'        => $query->orderBy('year'),
            'year_desc'       => $query->orderByDesc('year'),
            'parts_asc'       => $query->orderBy('num_parts'),
            'parts_desc'      => $query->orderByDesc('num_parts'),
            'name_asc'        => $query->orderBy('name'),
            'popularity_desc' => $query->orderByDesc('favorited_by_count'),
            default           => $query->orderByDesc('year'),
        };

        $localSets = $query->paginate(24)->withQueryString();

        // Sous-thèmes disponibles pour le filtre
        $subThemes = LegoSet::whereNotNull('sub_theme')
            ->distinct()->orderBy('sub_theme')->pluck('sub_theme');

        $favoriteIds = Auth::check()
            ? Auth::user()->favorites()->pluck('lego_sets.id')->toArray()
            : [];

        $ownedIds = Auth::check()
            ? Auth::user()->ownedSets()->pluck('lego_sets.id')->toArray()
            : [];

        return view('catalogue.index', compact(
            'localSets', 'search', 'favoriteIds', 'ownedIds',
            'subThemes', 'subTheme', 'sort',
            'yearMin', 'yearMax', 'partsMin', 'partsMax'
        ));
    }

    public function show(LegoSet $legoSet)
    {
        $legoSet->load(['comments.user', 'ratings']);

        $isFavorite = Auth::check()
            ? Auth::user()->favorites()->where('lego_sets.id', $legoSet->id)->exists()
            : false;

        $isOwned = Auth::check()
            ? Auth::user()->ownedSets()->where('lego_sets.id', $legoSet->id)->exists()
            : false;

        $userRating = Auth::check()
            ? $legoSet->ratings()->where('user_id', Auth::id())->value('value')
            : null;

        return view('catalogue.show', compact('legoSet', 'isFavorite', 'isOwned', 'userRating'));
    }

    // Récupère l'ID du thème Star Wars parent, puis tous ses sous-thèmes
    private function getStarWarsThemeIds(): array
    {
        $allThemes = [];
        $url = "{$this->apiBase}/themes/";

        do {
            $response = Http::withHeaders(['Authorization' => "key {$this->apiKey}"])
                ->get($url, ['page_size' => 1000]);

            if (!$response->ok()) break;

            $data = $response->json();
            $allThemes = array_merge($allThemes, $data['results'] ?? []);
            $url = $data['next'] ?? null;
        } while ($url);

        // Trouve le thème parent "Star Wars"
        $parentId = null;
        foreach ($allThemes as $theme) {
            if (strtolower($theme['name']) === 'star wars' && empty($theme['parent_id'])) {
                $parentId = $theme['id'];
                break;
            }
        }

        if (!$parentId) return [];

        // Parent + enfants avec leur nom
        $themes = [['id' => $parentId, 'name' => 'Star Wars']];
        foreach ($allThemes as $theme) {
            if (($theme['parent_id'] ?? null) == $parentId) {
                $themes[] = ['id' => $theme['id'], 'name' => $theme['name']];
            }
        }

        return $themes;
    }

    private function fetchSetsForTheme(int $themeId, string $subThemeName): void
    {
        $url = "{$this->apiBase}/sets/";
        $params = ['theme_id' => $themeId, 'page_size' => 100, 'ordering' => '-year'];

        do {
            $response = Http::withHeaders(['Authorization' => "key {$this->apiKey}"])
                ->get($url, $params);

            if (!$response->ok()) break;

            $data = $response->json();

            foreach ($data['results'] ?? [] as $set) {
                LegoSet::updateOrCreate(
                    ['set_num' => $set['set_num']],
                    [
                        'name'      => $set['name'],
                        'year'      => $set['year'],
                        'num_parts' => $set['num_parts'],
                        'theme'     => 'Star Wars',
                        'sub_theme' => $subThemeName,
                        'image_url' => $set['set_img_url'] ?? null,
                    ]
                );
            }

            $url    = $data['next'] ?? null;
            $params = [];
        } while ($url);
    }

    private function fetchAllSets(): void
    {
        if (!$this->apiKey) return;

        $themes = $this->getStarWarsThemeIds();

        foreach ($themes as $theme) {
            $this->fetchSetsForTheme($theme['id'], $theme['name']);
        }
    }

    public function sync()
    {
        $this->fetchAllSets();
        return redirect('/catalogue')->with('success', 'Catalogue synchronisé depuis l\'API.');
    }
}
