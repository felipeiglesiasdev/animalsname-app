<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ $description }}" />
        <meta name="keywords" content="{{ $keywords->join(', ') }}" />
        <link rel="canonical" href="{{ $canonical }}" />
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                :root { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
                body { margin: 0; background: #f8fafc; color: #0f172a; }
                a { color: inherit; text-decoration: none; }
            </style>
        @endif
    </head>
    <body class="antialiased">
        <div class="min-h-screen bg-slate-50 text-slate-900">
            <header class="border-b border-slate-200 bg-white/80 backdrop-blur">
                <div class="mx-auto max-w-6xl px-6 py-8">
                    <p class="text-sm font-semibold uppercase tracking-widest text-emerald-600">SEO Taxonômico</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">{{ $pageTitle }}</h1>
                    <p class="mt-3 max-w-4xl text-lg text-slate-600">{{ $description }}</p>
                    <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 font-medium text-emerald-700">{{ $animals->count() }} entradas</span>
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1">Palavras-chave otimizadas: {{ $keywords->count() }}</span>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-6xl px-6 py-12 space-y-12">
                <section class="grid gap-8 lg:grid-cols-3">
                    <div class="lg:col-span-2 space-y-10">
                        @foreach ($structuredList as $kingdom => $items)
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold">{{ strtoupper(substr($kingdom, 0, 1)) }}</div>
                                    <div>
                                        <h2 class="text-2xl font-semibold">Reino {{ $kingdom }}</h2>
                                        <p class="text-sm text-slate-500">Classificações destacadas para {{ $items->count() }} espécies.</p>
                                    </div>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    @foreach ($items as $entry)
                                        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md">
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <h3 class="text-lg font-semibold text-slate-900">{{ $entry['title'] }}</h3>
                                                    @if ($entry['scientific_name'])
                                                        <p class="text-sm italic text-emerald-700">{{ $entry['scientific_name'] }}</p>
                                                    @endif
                                                </div>
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $kingdom }}</span>
                                            </div>
                                            @if ($entry['summary'])
                                                <p class="mt-3 text-sm text-slate-600">{{ $entry['summary'] }}</p>
                                            @endif
                                            <div class="mt-4 flex flex-wrap gap-2">
                                                @foreach ($entry['taxonomy'] as $tag)
                                                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                            <p class="mt-3 text-xs text-slate-500">Slug: {{ $entry['slug'] }}</p>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <aside class="sticky top-8 h-fit space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-xl font-semibold">API pronta para SEO</h2>
                        <p class="text-sm text-slate-600">Use a API para alimentar páginas específicas e repetir palavras-chave de taxonomia sem conteúdo duplicado.</p>
                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="font-semibold text-slate-800">Listar animais</p>
                                <code class="mt-1 block rounded bg-slate-900 px-3 py-2 text-xs text-emerald-100">GET /api/animals?kingdom=Animalia&q=tigre</code>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800">Animal por slug</p>
                                <code class="mt-1 block rounded bg-slate-900 px-3 py-2 text-xs text-emerald-100">GET /api/animals/tigre-de-bengala</code>
                            </div>
                            <ul class="list-disc space-y-1 pl-5 text-slate-600">
                                <li>Filtros por reino e busca parcial.</li>
                                <li>Retorno inclui meta title, description e keywords.</li>
                                <li>Ordenação taxonômica para títulos semanticamente ricos.</li>
                            </ul>
                        </div>
                        <div class="rounded-lg bg-emerald-50 p-4 text-sm text-emerald-900">
                            <p class="font-semibold">Dica de SEO</p>
                            <p>Combine nome comum + gênero + espécie nos títulos das páginas para cobrir palavras-chave de cauda longa.</p>
                        </div>
                    </aside>
                </section>
            </main>
        </div>

        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => $pageTitle,
                'description' => $description,
                'itemListElement' => $structuredList->flatMap(function ($items, $kingdom) {
                    return $items->map(function ($entry, $index) use ($kingdom) {
                        return [
                            '@type' => 'ListItem',
                            'position' => $index + 1,
                            'name' => $entry['title'],
                            'item' => [
                                '@type' => 'Thing',
                                'name' => $entry['title'],
                                'alternateName' => $entry['scientific_name'],
                                'description' => $entry['summary'],
                                'keywords' => implode(', ', $entry['taxonomy']),
                                'url' => url('/api/animals/' . $entry['slug']),
                                'additionalType' => 'https://schema.org/Taxon',
                            ],
                        ];
                    });
                })->values(),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    </body>
</html>
