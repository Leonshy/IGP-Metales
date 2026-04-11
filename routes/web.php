<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Frontend;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────────────────
// FRONTEND PÚBLICO
// ─────────────────────────────────────────────────────────────
Route::get('/', [Frontend\HomeController::class, 'index'])->name('home');

// IGP — Institucional
Route::get('/igp/sobre-nosotros', [Frontend\PageController::class, 'about'])->name('about');
Route::get('/igp/certificados-y-calidad', [Frontend\PageController::class, 'quality'])->name('quality');
Route::get('/igp/capacitacion-y-desarrollos', [Frontend\PageController::class, 'training'])->name('training');

// Documentos técnicos
Route::get('/documentos', [Frontend\DocumentController::class, 'index'])->name('documents.index');
Route::get('/documentos/{slug}', [Frontend\DocumentController::class, 'show'])->name('documents.show');

// Productos
Route::get('/productos', [Frontend\ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{slug}', [Frontend\ProductController::class, 'show'])->name('products.show');

// Servicios
Route::get('/servicios', [Frontend\ServiceController::class, 'index'])->name('services.index');
Route::get('/servicios/{slug}', [Frontend\ServiceController::class, 'show'])->name('services.show');

// Novedades / Blog
Route::get('/novedades', [Frontend\PostController::class, 'index'])->name('posts.index');
Route::get('/novedades/{slug}', [Frontend\PostController::class, 'show'])->name('posts.show');

// Galería
Route::get('/galeria', [Frontend\GalleryController::class, 'index'])->name('gallery');

// Contacto
Route::get('/contacto', [Frontend\ContactController::class, 'index'])->name('contact');
Route::post('/contacto', [Frontend\ContactController::class, 'store'])->name('contact.store');

// Cotización
Route::get('/cotizacion', [Frontend\ContactController::class, 'quote'])->name('quote');
Route::post('/cotizacion', [Frontend\ContactController::class, 'storeQuote'])->name('quote.store');


// ─────────────────────────────────────────────────────────────
// PANEL ADMINISTRATIVO
// ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
    Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');

    // Panel protegido
    Route::middleware('admin')->group(function () {

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Biblioteca multimedia
        Route::get('/media', [Admin\MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [Admin\MediaController::class, 'store'])->name('media.store');
        Route::put('/media/{media}', [Admin\MediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{media}', [Admin\MediaController::class, 'destroy'])->name('media.destroy');
        Route::get('/media/picker', [Admin\MediaController::class, 'picker'])->name('media.picker');

        // Páginas institucionales
        Route::resource('pages', Admin\PageController::class)->except(['show']);

        // Productos
        Route::resource('products', Admin\ProductController::class)->except(['show']);

        // Servicios
        Route::resource('services', Admin\ServiceController::class)->except(['show']);

        // Novedades
        Route::resource('posts', Admin\PostController::class)->except(['show']);

        // Documentos técnicos
        Route::resource('documents', Admin\DocumentController::class)->except(['show']);

        // Certificaciones
        Route::resource('certifications', Admin\CertificationController::class)->except(['show']);

        // Banners
        Route::resource('banners', Admin\BannerController::class)->except(['show']);

        // Galería
        Route::resource('gallery', Admin\GalleryController::class)->except(['show']);

        // Contactos y cotizaciones
        Route::get('/contacts', [Admin\ContactController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contact}', [Admin\ContactController::class, 'show'])->name('contacts.show');
        Route::patch('/contacts/{contact}/status', [Admin\ContactController::class, 'updateStatus'])->name('contacts.status');
        Route::delete('/contacts/{contact}', [Admin\ContactController::class, 'destroy'])->name('contacts.destroy');

        // Usuarios (solo admin)
        Route::resource('users', Admin\UserController::class)->except(['show']);

        // Configuraciones
        Route::get('/settings/general', [Admin\SettingsController::class, 'general'])->name('settings.general');
        Route::post('/settings/general', [Admin\SettingsController::class, 'saveGeneral'])->name('settings.general.save');
        Route::get('/settings/contact', [Admin\SettingsController::class, 'contact'])->name('settings.contact');
        Route::post('/settings/contact', [Admin\SettingsController::class, 'saveContact'])->name('settings.contact.save');
        Route::get('/settings/social', [Admin\SettingsController::class, 'social'])->name('settings.social');
        Route::post('/settings/social', [Admin\SettingsController::class, 'saveSocial'])->name('settings.social.save');
        Route::get('/settings/integrations', [Admin\SettingsController::class, 'integrations'])->name('settings.integrations');
        Route::post('/settings/integrations', [Admin\SettingsController::class, 'saveIntegrations'])->name('settings.integrations.save');
    });
});
