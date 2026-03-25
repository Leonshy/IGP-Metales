<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\MediaService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct(private MediaService $mediaService) {}

    public function general()
    {
        $settings = SiteSetting::where('group', 'general')->pluck('value', 'key');
        return view('admin.settings.general', compact('settings'));
    }

    public function saveGeneral(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:500',
        ]);

        $fields = ['site_name', 'site_tagline', 'site_description'];

        // Handle logo upload
        if ($request->hasFile('logo_file')) {
            $media = $this->mediaService->upload($request->file('logo_file'), 'branding');
            SiteSetting::set('logo', $media->url);
        }
        if ($request->hasFile('favicon_file')) {
            $media = $this->mediaService->upload($request->file('favicon_file'), 'branding');
            SiteSetting::set('favicon', $media->url);
        }

        foreach ($fields as $field) {
            SiteSetting::set($field, $request->input($field));
        }

        SiteSetting::clearCache();

        return back()->with('success', 'Configuración general guardada.');
    }

    public function contact()
    {
        $settings = SiteSetting::where('group', 'contact')->pluck('value', 'key');
        return view('admin.settings.contact', compact('settings'));
    }

    public function saveContact(Request $request)
    {
        $fields = ['phone', 'whatsapp', 'email', 'contact_email', 'address', 'schedule', 'map_embed'];
        foreach ($fields as $field) {
            SiteSetting::updateOrCreate(['key' => $field], ['value' => $request->input($field), 'group' => 'contact']);
        }
        SiteSetting::clearCache();
        return back()->with('success', 'Datos de contacto guardados.');
    }

    public function social()
    {
        $settings = SiteSetting::where('group', 'social')->pluck('value', 'key');
        return view('admin.settings.social', compact('settings'));
    }

    public function saveSocial(Request $request)
    {
        $networks = ['facebook', 'instagram', 'linkedin', 'youtube', 'twitter'];
        foreach ($networks as $net) {
            SiteSetting::updateOrCreate(['key' => "social_{$net}"], ['value' => $request->input("social_{$net}"), 'group' => 'social']);
        }
        SiteSetting::clearCache();
        return back()->with('success', 'Redes sociales guardadas.');
    }

    public function integrations()
    {
        $settings = SiteSetting::where('group', 'integrations')->pluck('value', 'key');
        return view('admin.settings.integrations', compact('settings'));
    }

    public function saveIntegrations(Request $request)
    {
        $fields = [
            'google_analytics_id', 'meta_pixel_id',
            'hcaptcha_site_key', 'hcaptcha_secret_key',
            'whatsapp_float_enabled', 'custom_scripts_head', 'custom_scripts_body',
        ];
        foreach ($fields as $field) {
            SiteSetting::updateOrCreate(['key' => $field], ['value' => $request->input($field), 'group' => 'integrations']);
        }
        SiteSetting::clearCache();
        return back()->with('success', 'Integraciones guardadas.');
    }
}
