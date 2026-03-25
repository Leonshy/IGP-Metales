<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Productos
            ['type' => 'product', 'name' => 'Acero Inoxidable',  'slug' => 'acero-inoxidable',  'order' => 1],
            ['type' => 'product', 'name' => 'Hierro y Acero',    'slug' => 'hierro-acero',        'order' => 2],
            ['type' => 'product', 'name' => 'Chapas',            'slug' => 'chapas',              'order' => 3],
            ['type' => 'product', 'name' => 'Caños y Tubos',     'slug' => 'canos-tubos',         'order' => 4],
            ['type' => 'product', 'name' => 'Perfiles',          'slug' => 'perfiles',            'order' => 5],
            ['type' => 'product', 'name' => 'Varillas',          'slug' => 'varillas',            'order' => 6],

            // Novedades
            ['type' => 'news', 'name' => 'Innovación Metalúrgica', 'slug' => 'innovacion-metalurgica', 'order' => 1],
            ['type' => 'news', 'name' => 'Noticias IGP',           'slug' => 'noticias-igp',           'order' => 2],
            ['type' => 'news', 'name' => 'Tendencias del Sector',  'slug' => 'tendencias-sector',      'order' => 3],
            ['type' => 'news', 'name' => 'Publicaciones Técnicas', 'slug' => 'publicaciones-tecnicas', 'order' => 4],

            // Documentos
            ['type' => 'document', 'name' => 'Fichas Técnicas',        'slug' => 'fichas-tecnicas',        'order' => 1],
            ['type' => 'document', 'name' => 'Normas y Especificaciones','slug' => 'normas-especificaciones','order' => 2],
            ['type' => 'document', 'name' => 'Catálogos',              'slug' => 'catalogos',              'order' => 3],
            ['type' => 'document', 'name' => 'Capacitación',           'slug' => 'capacitacion',           'order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], array_merge($cat, ['is_active' => true]));
        }
    }
}
