<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Corte Industrial de Precisión',
                'subtitle' => 'Guillotina, plasma y láser para todo tipo de materiales',
                'content' => '<h3>Servicio de Corte</h3><p>Contamos con equipamiento de última generación para el corte industrial de materiales metálicos. Trabajamos con guillotina hidráulica de alta tonelaje, plasma CNC y mesa de oxicorte, garantizando tolerancias de ±0.1mm en todos los procesos.</p><h4>Capacidades</h4><ul><li>Guillotina: hasta 12mm de espesor, 3000mm de ancho</li><li>Plasma CNC: aceros de 1mm a 80mm</li><li>Oxicorte: aceros de 10mm a 200mm</li><li>Materiales: acero al carbono, acero inoxidable, aluminio</li></ul>',
                'icon' => 'scissors',
                'is_featured' => true,
                'order' => 1,
                'slug' => 'corte-industrial-precision',
                'meta_title' => 'Corte Industrial de Precisión | IGP Metales',
                'meta_description' => 'Servicio de corte industrial con guillotina, plasma y oxicorte. IGP Metales Paraguay.',
            ],
            [
                'title' => 'Plegado y Conformado',
                'subtitle' => 'Plegadoras CNC para geometrías complejas',
                'content' => '<h3>Servicio de Plegado</h3><p>Nuestras plegadoras hidráulicas CNC permiten obtener dobleces precisos en materiales de hasta 12mm de espesor y 4000mm de longitud. Trabajamos con tolerancias angulares de ±0.5° y dimensionales de ±0.5mm.</p><h4>Equipamiento</h4><ul><li>Plegadora CNC 250 Tn / 4000mm</li><li>Plegadora CNC 110 Tn / 3000mm</li><li>Software de secuenciamiento automático</li><li>Herramientas para todo tipo de perfiles y geometrías</li></ul>',
                'icon' => 'triangle',
                'is_featured' => true,
                'order' => 2,
                'slug' => 'plegado-conformado',
                'meta_title' => 'Plegado y Conformado de Metales | IGP Metales',
                'meta_description' => 'Servicio de plegado industrial CNC. Tolerancias de alta precisión. IGP Metales Paraguay.',
            ],
            [
                'title' => 'Soldadura Industrial',
                'subtitle' => 'MIG, TIG, SMAW y soldadura robotizada',
                'content' => '<h3>Servicio de Soldadura</h3><p>Nuestros soldadores certificados aplican los procesos más avanzados para garantizar uniones de alta calidad en todo tipo de materiales metálicos. Todos los procesos siguen procedimientos calificados bajo normas AWS e ISO.</p><h4>Procesos disponibles</h4><ul><li>TIG (GTAW): acero inoxidable, aluminio, titanio</li><li>MIG/MAG (GMAW): acero al carbono y aleaciones</li><li>SMAW: estructuras pesadas, mantenimiento</li><li>Soldadura por puntos y costura</li></ul>',
                'icon' => 'lightning',
                'is_featured' => true,
                'order' => 3,
                'slug' => 'soldadura-industrial',
                'meta_title' => 'Soldadura Industrial TIG MIG | IGP Metales',
                'meta_description' => 'Servicio de soldadura industrial certificada TIG, MIG y SMAW. IGP Metales Paraguay.',
            ],
            [
                'title' => 'Mecanizado CNC',
                'subtitle' => 'Torno, fresa y centros de maquinado de alta precisión',
                'content' => '<h3>Servicio de Mecanizado</h3><p>El área de mecanizado de IGP Metales cuenta con tornos CNC de última generación, centros de fresado vertical y herramientas de medición Mitutoyo, garantizando piezas con tolerancias de ±0.01mm para aplicaciones de alta exigencia.</p><h4>Capacidades</h4><ul><li>Torneado: diámetros hasta 500mm, longitudes hasta 2000mm</li><li>Fresado: mesas 1000x600mm</li><li>Taladrado de precisión</li><li>Rectificado plano y cilíndrico</li></ul>',
                'icon' => 'gear',
                'is_featured' => true,
                'order' => 4,
                'slug' => 'mecanizado-cnc',
                'meta_title' => 'Mecanizado CNC Industrial | IGP Metales Paraguay',
                'meta_description' => 'Mecanizado CNC de precisión. Torno, fresa y centros de maquinado. IGP Metales.',
            ],
            [
                'title' => 'Fabricación a Medida',
                'subtitle' => 'Diseño y fabricación de estructuras y piezas metálicas personalizadas',
                'content' => '<h3>Fabricación a Medida</h3><p>Desarrollamos proyectos de fabricación metálica a medida desde el diseño conceptual hasta la entrega final instalada. Contamos con ingenieros proyectistas y operarios calificados para ejecutar proyectos de cualquier escala.</p><h4>Líneas de fabricación</h4><ul><li>Estructuras metálicas para industria y construcción</li><li>Depósitos y recipientes a presión (certificados)</li><li>Maquinaria y equipos industriales</li><li>Módulos y cabinas industriales</li><li>Escaleras, plataformas y pasarelas</li></ul>',
                'icon' => 'tools',
                'is_featured' => true,
                'order' => 5,
                'slug' => 'fabricacion-a-medida',
                'meta_title' => 'Fabricación Metálica a Medida | IGP Metales Paraguay',
                'meta_description' => 'Fabricación metálica industrial a medida. Estructuras, depósitos, maquinaria. IGP Metales.',
            ],
            [
                'title' => 'Asesoría Técnica',
                'subtitle' => 'Ingenieros especializados al servicio de tu proyecto',
                'content' => '<h3>Asesoría Técnica Especializada</h3><p>Nuestro equipo de ingenieros metalúrgicos y mecánicos brinda consultoría técnica para la selección de materiales, optimización de procesos y solución de problemas en campo. Trabajamos con empresas de todos los sectores: agroindustria, petroquímica, construcción y manufactura.</p><h4>Servicios de asesoría</h4><ul><li>Selección y especificación de materiales</li><li>Análisis de fallas y soluciones</li><li>Ingeniería de detalle para fabricaciones</li><li>Visitas técnicas a planta cliente</li><li>Soporte en licitaciones y proyectos</li></ul>',
                'icon' => 'person-workspace',
                'is_featured' => false,
                'order' => 6,
                'slug' => 'asesoria-tecnica',
                'meta_title' => 'Asesoría Técnica Metalúrgica | IGP Metales Paraguay',
                'meta_description' => 'Asesoría técnica especializada en materiales y procesos metalúrgicos. IGP Metales.',
            ],
            [
                'title' => 'Logística y Distribución',
                'subtitle' => 'Flota propia para entrega en toda la región',
                'content' => '<h3>Logística Industrial</h3><p>IGP Metales cuenta con flota propia de transporte pesado y equipos de izaje para la entrega de materiales en toda la República del Paraguay y países limítrofes. Coordinamos los envíos para ajustarnos a los tiempos y requerimientos de cada obra o industria.</p><h4>Capacidades logísticas</h4><ul><li>Camiones plataforma hasta 30 toneladas</li><li>Grúa de hasta 20 toneladas</li><li>Embalaje especializado para exportación</li><li>Coordinación de transporte internacional</li></ul>',
                'icon' => 'truck',
                'is_featured' => false,
                'order' => 7,
                'slug' => 'logistica-distribucion',
                'meta_title' => 'Logística y Distribución de Metales | IGP Metales',
                'meta_description' => 'Logística y distribución de materiales metálicos en Paraguay. Flota propia. IGP Metales.',
            ],
        ];

        foreach ($services as $data) {
            $data['status'] = 'published';
            Service::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
