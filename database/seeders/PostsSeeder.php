<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();
        $cat1 = Category::where('slug', 'innovacion-metalurgica')->first();
        $cat2 = Category::where('slug', 'noticias-igp')->first();
        $cat3 = Category::where('slug', 'tendencias-sector')->first();

        $posts = [
            [
                'title' => 'IGP Metales amplía su capacidad de corte con nueva tecnología plasma CNC',
                'subtitle' => 'Inversión en equipamiento de última generación',
                'excerpt' => 'Industrias Globales Paraguayas incorpora una nueva mesa de plasma CNC de alta definición que duplica la capacidad de corte y reduce los tiempos de entrega para los clientes industriales.',
                'content' => '<p>En el marco de su plan de modernización industrial, <strong>IGP Metales</strong> ha completado la instalación de una nueva mesa de corte por plasma CNC de alta definición, incorporando la más reciente tecnología en procesamiento de materiales metálicos en Paraguay.</p><h3>Características del nuevo equipamiento</h3><p>La nueva mesa plasma cuenta con un área de corte de 3000x6000mm y es capaz de procesar aceros de hasta 80mm de espesor con una velocidad de corte 40% superior a los sistemas convencionales. El sistema CNC integrado permite programación directa desde archivos CAD/CAM.</p><h3>Impacto en los tiempos de entrega</h3><p>Esta incorporación permite a IGP Metales reducir los tiempos de entrega en corte industrial en un 35%, beneficiando directamente a los clientes del sector construcción, minería y manufactura en todo el país.</p>',
                'category_id' => $cat2?->id,
                'user_id' => $admin?->id,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(5),
                'slug' => 'igp-amplia-capacidad-corte-plasma-cnc',
                'meta_title' => 'IGP Metales amplía capacidad con plasma CNC | Novedades',
                'meta_description' => 'IGP Metales incorpora nueva tecnología de corte plasma CNC de alta definición. Conocé los detalles de esta inversión.',
            ],
            [
                'title' => 'Tendencias 2025 en la industria del acero inoxidable: lo que todo ingeniero debe saber',
                'subtitle' => 'Nuevos grados y aplicaciones en el mercado latinoamericano',
                'excerpt' => 'El mercado del acero inoxidable muestra una transformación profunda en 2025, con nuevos grados duplex, mayor demanda de superficies especiales y creciente adopción en la industria farmacéutica regional.',
                'content' => '<p>La industria global del acero inoxidable atraviesa un período de transformación significativa. Los aceros dúplex y súper dúplex están ganando terreno frente a los austeníticos tradicionales en aplicaciones donde la resistencia a la corrosión bajo tensión y la resistencia mecánica son críticas.</p><h3>Aceros Dúplex: el futuro del sector</h3><p>Los aceros inoxidables dúplex (ASTM A790, grados 2205 y 2507) combinan propiedades austeníticas y ferríticas, ofreciendo una resistencia mecánica dos veces superior al AISI 304 con igual o mejor resistencia a la corrosión en ambientes clorurados.</p><h3>Superficies especiales y acabados</h3><p>La demanda de superficies con texturas y acabados especiales (Hairline, PVD, satin) crece impulsada por el mercado de arquitectura y diseño de interiores de alta gama en América Latina.</p>',
                'category_id' => $cat3?->id,
                'user_id' => $admin?->id,
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(12),
                'slug' => 'tendencias-2025-acero-inoxidable',
                'meta_title' => 'Tendencias 2025 Acero Inoxidable | IGP Metales',
                'meta_description' => 'Descubrí las principales tendencias del mercado del acero inoxidable en 2025. IGP Metales.',
            ],
            [
                'title' => 'Guía práctica: ¿Cómo especificar correctamente materiales metálicos para proyectos industriales?',
                'subtitle' => 'Claves técnicas para ingenieros y responsables de compras',
                'excerpt' => 'La correcta especificación de materiales metálicos es fundamental para garantizar la durabilidad y seguridad de cualquier proyecto industrial. Esta guía técnica cubre los aspectos esenciales que todo profesional debe considerar.',
                'content' => '<p>Una especificación incorrecta o incompleta de materiales metálicos puede derivar en fallas prematuras, sobrecostos y retrasos en proyectos. A continuación presentamos los aspectos críticos que deben considerarse en cualquier proceso de selección de materiales.</p><h3>1. Identificar el ambiente de servicio</h3><p>El primer paso es caracterizar el ambiente donde el componente operará: temperatura, presión, presencia de agentes corrosivos (cloruros, ácidos), cargas mecánicas (estáticas, dinámicas, cíclicas) y requisitos de higiene (industria alimentaria, farmacéutica).</p><h3>2. Definir la norma aplicable</h3><p>Existen múltiples sistemas de normalización: ASTM (EE.UU.), EN (Europa), JIS (Japón). Es fundamental definir cuál aplica en el proyecto según los códigos de diseño utilizados (ASME, EN 13480, etc.).</p><h3>3. Especificar la forma del producto</h3><p>Chapa, tubo, perfil, varilla, barra. Cada forma tiene normas específicas que definen composición química, propiedades mecánicas, tolerancias dimensionales y condiciones de suministro.</p>',
                'category_id' => $cat1?->id,
                'user_id' => $admin?->id,
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(20),
                'slug' => 'guia-especificacion-materiales-metalicos',
                'meta_title' => 'Cómo especificar materiales metálicos | IGP Metales',
                'meta_description' => 'Guía técnica para la correcta especificación de materiales metálicos en proyectos industriales. IGP Metales Paraguay.',
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
