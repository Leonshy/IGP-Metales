<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name',        'value' => 'IGP Metales',                                                    'group' => 'general', 'type' => 'text',  'label' => 'Nombre del sitio'],
            ['key' => 'site_tagline',      'value' => 'Industrias Globales Paraguayas',                                 'group' => 'general', 'type' => 'text',  'label' => 'Eslogan'],
            ['key' => 'site_description',  'value' => 'Líderes en soluciones metálicas industriales en Paraguay. Acero, hierro, perfiles, servicios de corte, plegado, soldadura y más.', 'group' => 'general', 'type' => 'textarea', 'label' => 'Descripción del sitio'],
            ['key' => 'logo',              'value' => null,                                                              'group' => 'general', 'type' => 'image', 'label' => 'Logo'],
            ['key' => 'favicon',           'value' => null,                                                              'group' => 'general', 'type' => 'image', 'label' => 'Favicon'],

            // Contacto
            ['key' => 'phone',             'value' => '+595 21 728 9000',                                                'group' => 'contact', 'type' => 'text',  'label' => 'Teléfono'],
            ['key' => 'whatsapp',          'value' => '+595 981 000 111',                                                'group' => 'contact', 'type' => 'text',  'label' => 'WhatsApp'],
            ['key' => 'email',             'value' => 'info@igp.com.py',                                                 'group' => 'contact', 'type' => 'text',  'label' => 'Email general'],
            ['key' => 'contact_email',     'value' => 'info@igp.com.py',                                                 'group' => 'contact', 'type' => 'text',  'label' => 'Email para contactos'],
            ['key' => 'address',           'value' => 'Ruta PY09 Km 35, Zona Industrial, Villa Hayes, Paraguay',         'group' => 'contact', 'type' => 'text',  'label' => 'Dirección'],
            ['key' => 'schedule',          'value' => 'Lunes a Viernes 08:00 - 18:00 | Sábados 08:00 - 12:00',          'group' => 'contact', 'type' => 'text',  'label' => 'Horarios'],
            ['key' => 'map_embed',         'value' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3604.0!2d-57.71!3d-25.12!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zVmlsbGEgSGF5ZXM!5e0!3m2!1ses!2spy!4v1700000000000!5m2!1ses!2spy" width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy"></iframe>', 'group' => 'contact', 'type' => 'textarea', 'label' => 'Mapa embed'],

            // Social
            ['key' => 'social_facebook',   'value' => 'https://www.facebook.com/igpmetales',                             'group' => 'social', 'type' => 'text', 'label' => 'Facebook'],
            ['key' => 'social_instagram',  'value' => 'https://www.instagram.com/igpmetales',                            'group' => 'social', 'type' => 'text', 'label' => 'Instagram'],
            ['key' => 'social_linkedin',   'value' => 'https://www.linkedin.com/company/igp-metales',                    'group' => 'social', 'type' => 'text', 'label' => 'LinkedIn'],
            ['key' => 'social_youtube',    'value' => null,                                                               'group' => 'social', 'type' => 'text', 'label' => 'YouTube'],
            ['key' => 'social_twitter',    'value' => null,                                                               'group' => 'social', 'type' => 'text', 'label' => 'Twitter/X'],

            // Integraciones
            ['key' => 'google_analytics_id',  'value' => null, 'group' => 'integrations', 'type' => 'text',  'label' => 'Google Analytics ID'],
            ['key' => 'meta_pixel_id',         'value' => null, 'group' => 'integrations', 'type' => 'text',  'label' => 'Meta Pixel ID'],
            ['key' => 'hcaptcha_site_key',     'value' => null, 'group' => 'integrations', 'type' => 'text',  'label' => 'hCaptcha Site Key'],
            ['key' => 'hcaptcha_secret_key',   'value' => null, 'group' => 'integrations', 'type' => 'text',  'label' => 'hCaptcha Secret Key'],
            ['key' => 'whatsapp_float_enabled','value' => '1',  'group' => 'integrations', 'type' => 'boolean','label' => 'Botón flotante WhatsApp'],
            ['key' => 'custom_scripts_head',   'value' => null, 'group' => 'integrations', 'type' => 'textarea','label' => 'Scripts personalizados (head)'],
            ['key' => 'custom_scripts_body',   'value' => null, 'group' => 'integrations', 'type' => 'textarea','label' => 'Scripts personalizados (body)'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
