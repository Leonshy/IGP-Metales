<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;

class DocumentsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();
        $catFicha = Category::where('slug', 'fichas-tecnicas')->first();
        $catNorma = Category::where('slug', 'normas-especificaciones')->first();

        $docs = [
            [
                'title' => 'Ficha Técnica: Acero Inoxidable AISI 304',
                'subtitle' => 'Composición química, propiedades mecánicas y guía de selección',
                'content' => '<h3>Acero Inoxidable AISI 304 — Ficha Técnica Completa</h3><p>El acero inoxidable AISI 304 (equivalente EN 1.4301 / X5CrNi18-10) es el tipo más utilizado globalmente. Se caracteriza por su contenido de 18% cromo y 8% níquel, que confiere excelente resistencia a la corrosión atmosférica y en medios acuosos no clorurados.</p><h4>Composición química (% peso)</h4><p>C: máx. 0.07% | Si: máx. 1.0% | Mn: máx. 2.0% | P: máx. 0.045% | S: máx. 0.030% | Cr: 17.5-19.5% | Ni: 8.0-10.5%</p><h4>Propiedades mecánicas</h4><p>Tensión de rotura: 500-700 MPa | Límite elástico 0.2%: 210 MPa mín. | Alargamiento: 45% mín. | Dureza Brinell: 215 HB máx.</p>',
                'category_id' => $catFicha?->id,
                'user_id' => $admin?->id,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(30),
                'slug' => 'ficha-tecnica-acero-inoxidable-304',
                'meta_title' => 'Ficha Técnica Acero Inoxidable AISI 304 | IGP Metales',
                'meta_description' => 'Ficha técnica completa del acero inoxidable AISI 304. Composición, propiedades mecánicas y guía de selección.',
            ],
            [
                'title' => 'Norma ASTM A36 — Acero Estructural',
                'subtitle' => 'Requisitos y especificaciones para acero estructural de uso general',
                'content' => '<h3>ASTM A36 — Standard Specification for Carbon Structural Steel</h3><p>La norma ASTM A36 cubre perfiles estructurales de acero laminado en caliente, chapas, planchas y barras. Es la norma de referencia más utilizada en proyectos de construcción y estructuras metálicas en América.</p><h4>Composición química</h4><p>C: 0.25-0.29% máx. (según espesor) | Mn: 0.80-1.20% | P: 0.04% máx. | S: 0.05% máx. | Si: 0.40% máx.</p><h4>Propiedades mecánicas</h4><p>Tensión de fluencia: 250 MPa (36 ksi) mín. | Tensión de rotura: 400-550 MPa (58-80 ksi) | Alargamiento en 8 pulgadas: 20% mín.</p><h4>Formas del producto aplicables</h4><p>Perfiles W, S, M, HP, C, MC, L | Chapas y planchas | Barras y varillas</p>',
                'category_id' => $catNorma?->id,
                'user_id' => $admin?->id,
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(45),
                'slug' => 'norma-astm-a36-acero-estructural',
                'meta_title' => 'Norma ASTM A36 Acero Estructural | IGP Metales',
                'meta_description' => 'Resumen de la norma ASTM A36 para acero estructural. Composición y propiedades mecánicas. IGP Metales Paraguay.',
            ],
            [
                'title' => 'Guía de Selección: Acero vs. Acero Inoxidable',
                'subtitle' => '¿Cuándo usar cada material? Criterios técnicos y económicos',
                'content' => '<h3>Acero al Carbono vs. Acero Inoxidable</h3><p>La decisión entre acero al carbono y acero inoxidable depende de múltiples factores técnicos y económicos. Esta guía sintetiza los criterios de selección más relevantes para ingenieros y responsables de proyectos.</p><h3>Factores determinantes</h3><h4>Ambiente de operación</h4><p>En ambientes interiores secos, el acero al carbono protegido con pinturas o galvanizado suele ser la opción más económica. Para ambientes húmedos, marinos o con agentes químicos, el acero inoxidable es generalmente la opción más conveniente en el largo plazo.</p><h4>Costo total de propiedad</h4><p>Si bien el acero inoxidable tiene un costo inicial 4-8 veces superior al acero al carbono, su vida útil sin mantenimiento puede ser 10-20 veces mayor, resultando en un costo total de propiedad inferior.</p>',
                'category_id' => $catFicha?->id,
                'user_id' => $admin?->id,
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(60),
                'slug' => 'guia-seleccion-acero-vs-acero-inoxidable',
                'meta_title' => 'Guía Acero vs Acero Inoxidable | IGP Metales',
                'meta_description' => 'Criterios técnicos y económicos para seleccionar entre acero al carbono y acero inoxidable. IGP Metales.',
            ],
        ];

        foreach ($docs as $doc) {
            Document::updateOrCreate(['slug' => $doc['slug']], $doc);
        }
    }
}
