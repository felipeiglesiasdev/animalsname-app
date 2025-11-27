<?php

namespace Database\Seeders;

use App\Models\Animal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnimalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $animals = [
            [
                'common_name' => 'Tigre-de-bengala',
                'scientific_name' => 'Panthera tigris tigris',
                'kingdom' => 'Animalia',
                'phylum' => 'Chordata',
                'class' => 'Mammalia',
                'order' => 'Carnivora',
                'family' => 'Felidae',
                'genus' => 'Panthera',
                'species' => 'P. tigris',
                'summary' => 'Grande felino apex predador com pelagem listrada laranja e preta.',
            ],
            [
                'common_name' => 'Baleia-azul',
                'scientific_name' => 'Balaenoptera musculus',
                'kingdom' => 'Animalia',
                'phylum' => 'Chordata',
                'class' => 'Mammalia',
                'order' => 'Cetacea',
                'family' => 'Balaenopteridae',
                'genus' => 'Balaenoptera',
                'species' => 'B. musculus',
                'summary' => 'Maior animal conhecido, mamífero marinho filtrador que habita oceanos abertos.',
            ],
            [
                'common_name' => 'Águia-real',
                'scientific_name' => 'Aquila chrysaetos',
                'kingdom' => 'Animalia',
                'phylum' => 'Chordata',
                'class' => 'Aves',
                'order' => 'Accipitriformes',
                'family' => 'Accipitridae',
                'genus' => 'Aquila',
                'species' => 'A. chrysaetos',
                'summary' => 'Ave de rapina poderosa com visão aguçada e voo planado em grandes altitudes.',
            ],
            [
                'common_name' => 'Sapo-cururu',
                'scientific_name' => 'Rhinella marina',
                'kingdom' => 'Animalia',
                'phylum' => 'Chordata',
                'class' => 'Amphibia',
                'order' => 'Anura',
                'family' => 'Bufonidae',
                'genus' => 'Rhinella',
                'species' => 'R. marina',
                'summary' => 'Anfíbio robusto que produz toxinas cutâneas e se adapta a diversos ambientes.',
            ],
            [
                'common_name' => 'Tartaruga-de-pente',
                'scientific_name' => 'Eretmochelys imbricata',
                'kingdom' => 'Animalia',
                'phylum' => 'Chordata',
                'class' => 'Reptilia',
                'order' => 'Testudines',
                'family' => 'Cheloniidae',
                'genus' => 'Eretmochelys',
                'species' => 'E. imbricata',
                'summary' => 'Quelônio marinho de casco fino e bico curvo, crucial para equilíbrio dos recifes.',
            ],
            [
                'common_name' => 'Carvalho-europeu',
                'scientific_name' => 'Quercus robur',
                'kingdom' => 'Plantae',
                'phylum' => 'Tracheophyta',
                'class' => 'Magnoliopsida',
                'order' => 'Fagales',
                'family' => 'Fagaceae',
                'genus' => 'Quercus',
                'species' => 'Q. robur',
                'summary' => 'Árvore caducifólia de madeira nobre e folhas lobadas amplamente distribuída na Europa.',
            ],
            [
                'common_name' => 'Vitória-régia',
                'scientific_name' => 'Victoria amazonica',
                'kingdom' => 'Plantae',
                'phylum' => 'Tracheophyta',
                'class' => 'Magnoliopsida',
                'order' => 'Nymphaeales',
                'family' => 'Nymphaeaceae',
                'genus' => 'Victoria',
                'species' => 'V. amazonica',
                'summary' => 'Planta aquática amazônica de folhas circulares gigantes e flores perfumadas.',
            ],
            [
                'common_name' => 'Shiitake',
                'scientific_name' => 'Lentinula edodes',
                'kingdom' => 'Fungi',
                'phylum' => 'Basidiomycota',
                'class' => 'Agaricomycetes',
                'order' => 'Agaricales',
                'family' => 'Marasmiaceae',
                'genus' => 'Lentinula',
                'species' => 'L. edodes',
                'summary' => 'Cogumelo comestível muito cultivado, rico em umami e compostos bioativos.',
            ],
            [
                'common_name' => 'Levedura de panificação',
                'scientific_name' => 'Saccharomyces cerevisiae',
                'kingdom' => 'Fungi',
                'phylum' => 'Ascomycota',
                'class' => 'Saccharomycetes',
                'order' => 'Saccharomycetales',
                'family' => 'Saccharomycetaceae',
                'genus' => 'Saccharomyces',
                'species' => 'S. cerevisiae',
                'summary' => 'Microrganismo fermentador essencial para pães, cervejas e pesquisa genética.',
            ],
            [
                'common_name' => 'Ameba',
                'scientific_name' => 'Amoeba proteus',
                'kingdom' => 'Protista',
                'phylum' => 'Amoebozoa',
                'class' => 'Tubulinea',
                'order' => 'Amoebida',
                'family' => 'Amoebidae',
                'genus' => 'Amoeba',
                'species' => 'A. proteus',
                'summary' => 'Protozoário de vida livre que se move e se alimenta por pseudópodes.',
            ],
            [
                'common_name' => 'Salmonela',
                'scientific_name' => 'Salmonella enterica',
                'kingdom' => 'Bacteria',
                'phylum' => 'Pseudomonadota',
                'class' => 'Gammaproteobacteria',
                'order' => 'Enterobacterales',
                'family' => 'Enterobacteriaceae',
                'genus' => 'Salmonella',
                'species' => 'S. enterica',
                'summary' => 'Bactéria intestinal patogênica amplamente estudada em segurança alimentar.',
            ],
            [
                'common_name' => 'Haloarqueia',
                'scientific_name' => 'Halobacterium salinarum',
                'kingdom' => 'Archaea',
                'phylum' => 'Euryarchaeota',
                'class' => 'Halobacteria',
                'order' => 'Halobacteriales',
                'family' => 'Halobacteriaceae',
                'genus' => 'Halobacterium',
                'species' => 'H. salinarum',
                'summary' => 'Arqueia halófila extrema que produz pigmentos avermelhados em salinas.',
            ],
        ];

        foreach ($animals as $animal) {
            Animal::updateOrCreate(
                ['slug' => Str::slug($animal['common_name'])],
                array_merge($animal, ['slug' => Str::slug($animal['common_name'])])
            );
        }
    }
}
