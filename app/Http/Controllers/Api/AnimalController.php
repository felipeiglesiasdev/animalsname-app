<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnimalController extends Controller
{
    /**
     * Return a filtered list of animals with taxonomy fields for SEO-rich content.
     */
    public function index(Request $request)
    {
        $query = Animal::query();

        $query->when($request->query('kingdom'), function ($query, $kingdom) {
            $query->where('kingdom', $kingdom);
        });

        $query->when($request->query('q'), function ($query, $term) {
            $like = '%' . $term . '%';
            $query->where(function ($search) use ($like) {
                $search->where('common_name', 'like', $like)
                    ->orWhere('scientific_name', 'like', $like)
                    ->orWhere('genus', 'like', $like)
                    ->orWhere('species', 'like', $like);
            });
        });

        $animals = $query
            ->orderBy('kingdom')
            ->orderBy('phylum')
            ->orderBy('class')
            ->orderBy('order')
            ->orderBy('family')
            ->orderBy('genus')
            ->orderBy('common_name')
            ->get();

        $keywords = $animals
            ->flatMap(function ($animal) {
                return collect([
                    $animal->kingdom,
                    $animal->phylum,
                    $animal->class,
                    $animal->order,
                    $animal->family,
                    $animal->genus,
                    $animal->species,
                    $animal->common_name,
                    $animal->scientific_name,
                ])->filter();
            })
            ->unique()
            ->values();

        return response()->json([
            'data' => $animals,
            'seo' => [
                'meta_title' => 'Catálogo de nomes e taxonomia de animais',
                'meta_description' => 'Lista completa com nomes populares e classificação científica de espécies de todos os reinos.',
                'meta_keywords' => $keywords,
            ],
        ]);
    }

    /**
     * Show a single animal by slug.
     */
    public function show(string $slug)
    {
        $animal = Animal::where('slug', $slug)->firstOrFail();

        $keywords = collect([
            $animal->kingdom,
            $animal->phylum,
            $animal->class,
            $animal->order,
            $animal->family,
            $animal->genus,
            $animal->species,
            $animal->common_name,
            $animal->scientific_name,
        ])->filter();

        return response()->json([
            'data' => $animal,
            'seo' => [
                'meta_title' => sprintf('%s | Taxonomia %s', $animal->common_name, $animal->kingdom),
                'meta_description' => $animal->summary
                    ? $animal->summary
                    : sprintf('Classificação científica de %s (%s).', $animal->common_name, $animal->scientific_name ?? Str::title($animal->slug)),
                'meta_keywords' => $keywords->values(),
            ],
        ]);
    }
}
