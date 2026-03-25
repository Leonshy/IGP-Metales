<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'acero-inoxidable',
                'title' => 'Chapa de Acero Inoxidable AISI 304',
                'subtitle' => 'Acabado 2B y BA — Espesor 0.5mm a 12mm',
                'content' => '<h3>Características técnicas</h3><p>La chapa de acero inoxidable AISI 304 es el grado más utilizado en la industria alimentaria, farmacéutica y de equipos. Ofrece excelente resistencia a la corrosión, facilidad de soldadura y una apariencia estética superior.</p><h4>Especificaciones</h4><ul><li>Grado: AISI 304 / EN 1.4301</li><li>Acabados disponibles: 2B, BA, No. 4, 8 Mirror</li><li>Espesor: 0.5 — 12.0 mm</li><li>Anchos estándar: 1000 mm / 1219 mm / 1500 mm</li><li>Longitudes: 2000 mm / 2438 mm / 3000 mm o a medida</li></ul><h4>Aplicaciones</h4><p>Equipos de procesamiento alimentario, depósitos, piezas de arquitectura, equipos médicos, intercambiadores de calor.</p>',
                'is_featured' => true,
                'order' => 1,
                'slug' => 'chapa-acero-inoxidable-304',
                'meta_title' => 'Chapa Acero Inoxidable AISI 304 | IGP Metales Paraguay',
                'meta_description' => 'Chapa de acero inoxidable AISI 304 en Paraguay. Acabado 2B, BA y espejo. Stock permanente. Corte a medida. IGP Metales.',
            ],
            [
                'category' => 'acero-inoxidable',
                'title' => 'Tubo de Acero Inoxidable AISI 316L',
                'subtitle' => 'Alta resistencia a cloruros — Uso industrial y sanitario',
                'content' => '<h3>Descripción</h3><p>Los tubos de acero inoxidable AISI 316L se distinguen por su extraordinaria resistencia a la corrosión, especialmente en ambientes con presencia de cloruros y ácidos. El bajo contenido de carbono (L) minimiza la sensibilización en zonas de soldadura.</p><h4>Especificaciones</h4><ul><li>Grado: AISI 316L / EN 1.4404</li><li>Diámetros: DN 6 a DN 600</li><li>Espesores de pared: Schedule 5S a Schedule 80S</li><li>Longitudes estándar: 6 metros</li><li>Extremos: biselados, plano o roscado</li></ul>',
                'is_featured' => true,
                'order' => 2,
                'slug' => 'tubo-acero-inoxidable-316l',
                'meta_title' => 'Tubo Acero Inoxidable 316L | IGP Metales',
                'meta_description' => 'Tubo de acero inoxidable AISI 316L en Paraguay. Alta resistencia a la corrosión. IGP Metales.',
            ],
            [
                'category' => 'hierro-acero',
                'title' => 'Varilla Lisa de Acero SAE 1020',
                'subtitle' => 'Laminada en caliente — Diámetros 6mm a 100mm',
                'content' => '<h3>Descripción</h3><p>La varilla lisa de acero SAE 1020 es un producto de uso masivo en la construcción civil, fabricación mecánica y estructuras metálicas. Ofrece un excelente equilibrio entre resistencia mecánica y trabajabilidad.</p><h4>Especificaciones</h4><ul><li>Grado: SAE 1020 / ASTM A108</li><li>Diámetros: 6 a 100 mm</li><li>Longitudes: 6 metros (otras bajo pedido)</li><li>Tolerancias: DIN 7</li></ul>',
                'is_featured' => true,
                'order' => 3,
                'slug' => 'varilla-lisa-acero-sae-1020',
                'meta_title' => 'Varilla Lisa Acero SAE 1020 | IGP Metales Paraguay',
                'meta_description' => 'Varilla lisa de acero SAE 1020 en Paraguay. Diámetros 6 a 100mm. IGP Metales.',
            ],
            [
                'category' => 'chapas',
                'title' => 'Chapa de Hierro Negro Laminada en Caliente',
                'subtitle' => 'ASTM A36 — Espesor 1.5mm a 100mm',
                'content' => '<p>La chapa de hierro negro laminada en caliente (LC) es el producto de uso más extendido en estructuras metálicas, maquinaria y fabricación en general. Cumple con norma ASTM A36 y equivalentes.</p><h4>Especificaciones</h4><ul><li>Norma: ASTM A36 / EN S235JR</li><li>Espesor: 1.5 a 100 mm</li><li>Dimensiones: 1000x2000, 1219x2438, 1500x3000</li><li>Superficie: con incrustaciones de laminación</li></ul>',
                'is_featured' => true,
                'order' => 4,
                'slug' => 'chapa-hierro-negro-laminada-caliente',
                'meta_title' => 'Chapa Hierro Negro A36 | IGP Metales',
                'meta_description' => 'Chapa hierro negro ASTM A36 laminada en caliente. IGP Metales Paraguay.',
            ],
            [
                'category' => 'canos-tubos',
                'title' => 'Caño Estructural Cuadrado y Rectangular',
                'subtitle' => 'ASTM A500 — Secciones 20x20 a 300x300mm',
                'content' => '<p>Los caños estructurales de sección cuadrada y rectangular son fundamentales en la construcción de estructuras metálicas, muebles industriales, portones y aplicaciones de ingeniería civil y mecánica.</p><h4>Especificaciones</h4><ul><li>Norma: ASTM A500 Grado B</li><li>Secciones cuadradas: 20x20 hasta 300x300 mm</li><li>Secciones rectangulares: 20x40 hasta 200x400 mm</li><li>Espesores: 1.5 a 12.5 mm</li><li>Longitudes: 6 metros</li></ul>',
                'is_featured' => false,
                'order' => 5,
                'slug' => 'cano-estructural-cuadrado-rectangular',
                'meta_title' => 'Caño Estructural Cuadrado Rectangular | IGP Metales',
                'meta_description' => 'Caños estructurales cuadrados y rectangulares ASTM A500. IGP Metales Paraguay.',
            ],
            [
                'category' => 'perfiles',
                'title' => 'Perfil UPN — Viga U (Canal)',
                'subtitle' => 'EN 10365 — UPN 80 a UPN 400',
                'content' => '<p>El perfil UPN (U europeo de alas paralelas) es ampliamente utilizado en estructuras metálicas, grúas, vías de rodadura y fabricaciones industriales donde se requiere resistencia a la flexión y torsión.</p><h4>Especificaciones</h4><ul><li>Norma: EN 10365 / ASTM A36</li><li>Dimensiones: UPN 80 a UPN 400</li><li>Acero: S235JR / S355JR</li><li>Longitudes: 12 metros (otras bajo pedido)</li></ul>',
                'is_featured' => false,
                'order' => 6,
                'slug' => 'perfil-upn-viga-u',
                'meta_title' => 'Perfil UPN Viga U | IGP Metales Paraguay',
                'meta_description' => 'Perfil UPN viga en U para estructuras metálicas. IGP Metales Paraguay.',
            ],
        ];

        foreach ($products as $data) {
            $category = Category::where('slug', $data['category'])->first();
            unset($data['category']);
            $data['category_id'] = $category?->id;
            $data['status'] = 'published';
            Product::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
