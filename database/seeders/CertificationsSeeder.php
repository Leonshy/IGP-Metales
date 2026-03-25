<?php

namespace Database\Seeders;

use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationsSeeder extends Seeder
{
    public function run(): void
    {
        $certifications = [
            [
                'title' => 'ISO 9001:2015',
                'subtitle' => 'Sistema de Gestión de Calidad',
                'description' => 'Certificación internacional que avala nuestro sistema de gestión de la calidad, asegurando la mejora continua en todos los procesos de producción, distribución y atención al cliente.',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'ISO 14001:2015',
                'subtitle' => 'Gestión Ambiental',
                'description' => 'Norma internacional que certifica nuestro compromiso con la gestión ambiental responsable, minimizando el impacto de nuestras operaciones en el medio ambiente.',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'ISO 45001:2018',
                'subtitle' => 'Seguridad y Salud Ocupacional',
                'description' => 'Certificación que garantiza un entorno de trabajo seguro y saludable para todos nuestros colaboradores, contratistas y visitantes en nuestras instalaciones.',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Normas ASTM',
                'subtitle' => 'Cumplimiento de Estándares para Materiales Metálicos',
                'description' => 'Todos nuestros materiales cumplen con las normas ASTM International aplicables: ASTM A36, A108, A500, A240, A312 y demás especificaciones según el grado del producto.',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($certifications as $cert) {
            Certification::create($cert);
        }
    }
}
