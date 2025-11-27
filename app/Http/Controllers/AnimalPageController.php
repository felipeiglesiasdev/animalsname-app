<?php

namespace App\Http\Controllers;

use App\Models\Animal;

class AnimalPageController extends Controller
{
    public function index()
    {
        $animals = Animal::query()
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

        $description = 'Explore nomes populares e classificação completa de espécies de todos os reinos biológicos.';

        $structuredList = $animals->groupBy('kingdom')->map(function ($group) {
            return $group->map(function ($animal) {
                return [
                    'title' => $animal->common_name,
                    'taxonomy' => array_filter([
                        $animal->kingdom,
                        $animal->phylum,
                        $animal->class,
                        $animal->order,
                        $animal->family,
                        $animal->genus,
                        $animal->species,
                    ]),
                    'slug' => $animal->slug,
                    'scientific_name' => $animal->scientific_name,
                    'summary' => $animal->summary,
                ];
            })->values();
        });

        return view('welcome', [
            'animals' => $animals,
            'description' => $description,
            'keywords' => $keywords,
            'structuredList' => $structuredList,
            'pageTitle' => 'Catálogo de nomes de animais por taxonomia',
            'canonical' => url('/'),
        ]);
    }
}
