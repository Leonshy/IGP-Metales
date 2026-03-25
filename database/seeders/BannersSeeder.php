<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannersSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Soluciones Metálicas de Alta Precisión',
                'subtitle' => 'Industrias Globales Paraguayas',
                'description' => 'Fabricamos y distribuimos productos metálicos industriales con estándares internacionales. Calidad certificada ISO, servicio técnico especializado y entrega puntual.',
                'cta_text' => 'Ver Productos',
                'cta_url' => '/productos',
                'position' => 'home',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Acero Inoxidable y Materiales Metálicos de Primer Nivel',
                'subtitle' => 'Catálogo Industrial IGP',
                'description' => 'Más de 20 años abasteciendo a la industria paraguaya con los mejores materiales metálicos. Stock permanente y corte a medida.',
                'cta_text' => 'Solicitar Cotización',
                'cta_url' => '/cotizacion',
                'position' => 'home',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Capacidad Industrial para Proyectos de Cualquier Escala',
                'subtitle' => 'Servicios IGP Metales',
                'description' => 'Corte, plegado, soldadura, mecanizado y fabricación a medida. Tu proyecto industrial en manos de los mejores.',
                'cta_text' => 'Ver Servicios',
                'cta_url' => '/servicios',
                'position' => 'home',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }
    }
}
