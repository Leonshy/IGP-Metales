<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\QuoteRequest;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Service;
use App\Services\HCaptchaService;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __construct(private HCaptchaService $hcaptcha) {}

    public function index()
    {
        return view('frontend.contact');
    }

    public function store(ContactRequest $request)
    {
        // Verify hCaptcha
        if (!$this->hcaptcha->verify($request->input('h-captcha-response', ''))) {
            return back()->withErrors(['captcha' => 'Verificación de seguridad fallida. Intente nuevamente.'])->withInput();
        }

        $contact = Contact::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'message' => $request->message,
            'newsletter_consent' => $request->boolean('newsletter_consent'),
            'type' => 'contact',
            'ip_address' => $request->ip(),
        ]);

        $this->sendNotificationEmail($contact);

        return back()->with('success', '¡Gracias por contactarnos! Nos comunicaremos contigo a la brevedad.');
    }

    public function quote()
    {
        $products = Product::published()->orderBy('title')->get(['id', 'title']);
        $services = Service::published()->orderBy('title')->get(['id', 'title']);
        $productId = request('producto');
        $serviceId = request('servicio');
        $preselected = null;

        if ($productId) {
            $preselected = Product::find($productId);
        } elseif ($serviceId) {
            $preselected = Service::find($serviceId);
        }

        return view('frontend.quote', compact('products', 'services', 'preselected', 'productId', 'serviceId'));
    }

    public function storeQuote(QuoteRequest $request)
    {
        if (!$this->hcaptcha->verify($request->input('h-captcha-response', ''))) {
            return back()->withErrors(['captcha' => 'Verificación de seguridad fallida. Intente nuevamente.'])->withInput();
        }

        $contact = Contact::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'message' => $request->message,
            'newsletter_consent' => $request->boolean('newsletter_consent'),
            'type' => 'quote',
            'product_service_interest' => $request->product_service_interest,
            'product_id' => $request->product_id,
            'service_id' => $request->service_id,
            'ip_address' => $request->ip(),
        ]);

        $this->sendNotificationEmail($contact);

        return back()->with('success', '¡Gracias! Tu solicitud de cotización fue enviada. Te contactaremos pronto.');
    }

    private function sendNotificationEmail(Contact $contact): void
    {
        try {
            $to = \App\Helpers\SettingsHelper::contactEmail();
            Mail::send('emails.contact', ['contact' => $contact], function ($m) use ($contact, $to) {
                $m->to($to)->subject(
                    $contact->type === 'quote'
                        ? "Nueva solicitud de cotización - {$contact->full_name}"
                        : "Nuevo mensaje de contacto - {$contact->full_name}"
                );
            });
        } catch (\Exception $e) {
            \Log::error('Error sending contact email: ' . $e->getMessage());
        }
    }
}
