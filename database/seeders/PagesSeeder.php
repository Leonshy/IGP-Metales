<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();

        $pages = [
            [
                'section' => 'about',
                'title' => 'Sobre IGP Metales',
                'subtitle' => 'Más de dos décadas construyendo el Paraguay industrial',
                'slug' => 'sobre-nosotros',
                'status' => 'published',
                'order' => 1,
                'user_id' => $admin?->id,
                'content' => '<h2>Historia</h2><p>IGP Metales nació como una empresa familiar con visión industrial, comprometida con la calidad y el desarrollo del sector metalúrgico en Paraguay. Desde nuestros inicios, apostamos por la inversión en tecnología, la capacitación de nuestro equipo y la adopción de estándares internacionales que nos permitieran competir a nivel regional.</p><p>Hoy somos una empresa de referencia nacional e internacional, operando desde nuestra planta ubicada en Ruta PY09 Km 35, Villa Hayes, con capacidad para atender proyectos de escala industrial en toda la región.</p><h2>Misión</h2><p>Proveer soluciones metálicas industriales de alta calidad, contribuyendo al desarrollo de la industria paraguaya con estándares internacionales y un servicio técnico excepcional que genere valor sostenido para nuestros clientes, colaboradores y la sociedad.</p><h2>Visión</h2><p>Ser el referente regional más reconocido en el sector metalúrgico, posicionando a Paraguay como productor y transformador de materiales metálicos de clase mundial, integrados en cadenas de valor globales.</p><h2>Valores</h2><ul><li><strong>Calidad e Innovación:</strong> Mejora continua en todos nuestros procesos y productos.</li><li><strong>Compromiso y Responsabilidad:</strong> Cumplimiento de plazos y especificaciones con total transparencia.</li><li><strong>Integridad:</strong> Actuamos con ética en cada decisión comercial, técnica y ambiental.</li><li><strong>Identidad Paraguaya:</strong> Orgullo de ser industria nacional con proyección internacional.</li><li><strong>Trabajo en Equipo:</strong> El capital humano es nuestra ventaja competitiva más valiosa.</li></ul>',
                'meta_title' => 'Sobre IGP Metales | Industrias Globales Paraguayas',
                'meta_description' => 'Conocé la historia, misión, visión y valores de IGP Metales, empresa líder en metalurgia industrial en Paraguay.',
            ],
            [
                'section' => 'quality',
                'title' => 'Certificados y Calidad',
                'subtitle' => 'Excelencia certificada bajo estándares internacionales',
                'slug' => 'certificados-calidad',
                'status' => 'published',
                'order' => 1,
                'user_id' => $admin?->id,
                'content' => '<p>En IGP Metales, la calidad no es una opción sino el fundamento de cada proceso, decisión y producto que entregamos al mercado. Nuestro Sistema Integrado de Gestión garantiza que cada pieza, cada soldadura y cada entrega cumplan con los más exigentes estándares internacionales.</p><h3>Nuestro compromiso con la calidad</h3><p>La certificación bajo normas ISO no es un fin en sí mismo, sino el reflejo de una cultura organizacional orientada a la excelencia continua. Cada colaborador de IGP Metales está comprometido con los principios de calidad, seguridad y responsabilidad ambiental que guían nuestro sistema de gestión.</p>',
                'meta_title' => 'Certificados y Calidad | IGP Metales',
                'meta_description' => 'Certificaciones ISO 9001, ISO 14001, ISO 45001 y cumplimiento de normas ASTM. IGP Metales Paraguay.',
            ],
            [
                'section' => 'training',
                'title' => 'Capacitación y Desarrollos',
                'subtitle' => 'Formación técnica continua para la excelencia industrial',
                'slug' => 'capacitacion-desarrollos',
                'status' => 'published',
                'order' => 1,
                'user_id' => $admin?->id,
                'content' => '<p>En IGP Metales, el desarrollo del talento humano es una prioridad estratégica. Invertimos continuamente en la formación técnica de nuestros colaboradores y ofrecemos programas de capacitación para clientes, proveedores y técnicos del sector.</p><h3>Capacitación Interna</h3><p>Nuestro plan anual de capacitación interna incluye formación en procesos metalúrgicos avanzados, operación de equipos CNC, normas de calidad, seguridad industrial, soldadura certificada y gestión de proyectos. Trabajamos con instructores nacionales e internacionales y con programas e-learning de última generación.</p><h3>Capacitación para Clientes y Técnicos</h3><p>Ofrecemos talleres y seminarios técnicos sobre selección y especificación de materiales metálicos, procesos de fabricación, soldadura, control de calidad y aplicaciones industriales. Estos programas están dirigidos a ingenieros, técnicos y responsables de compras de empresas del sector.</p><h3>Desarrollo Tecnológico</h3><p>IGP Metales invierte constantemente en el desarrollo de nuevas capacidades productivas, incorporando tecnología de punta en corte CNC, mecanizado de precisión y procesamiento de superficies. Esta vocación innovadora nos permite ofrecer soluciones cada vez más complejas y de mayor valor agregado.</p>',
                'meta_title' => 'Capacitación y Desarrollos | IGP Metales Paraguay',
                'meta_description' => 'Programas de capacitación técnica en metalurgia y procesos industriales. IGP Metales Paraguay.',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
