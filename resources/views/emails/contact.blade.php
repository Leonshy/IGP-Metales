<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Nuevo mensaje</title></head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">
<div style="max-width:600px; margin:0 auto; background:#fff; border-radius:8px; overflow:hidden;">
    <div style="background:#0a1929; color:#fff; padding:24px;">
        <h2 style="margin:0; color:#ffc107;">
            {{ $contact->type === 'quote' ? '📋 Nueva Solicitud de Cotización' : '✉️ Nuevo Mensaje de Contacto' }}
        </h2>
        <p style="margin:8px 0 0; color:#ccc; font-size:14px;">IGP Metales — Panel de gestión</p>
    </div>
    <div style="padding:24px;">
        <table style="width:100%; border-collapse:collapse;">
            <tr><td style="padding:8px; border-bottom:1px solid #eee; font-weight:bold; width:140px; color:#555;">Nombre:</td>
                <td style="padding:8px; border-bottom:1px solid #eee;">{{ $contact->full_name }}</td></tr>
            <tr><td style="padding:8px; border-bottom:1px solid #eee; font-weight:bold; color:#555;">Email:</td>
                <td style="padding:8px; border-bottom:1px solid #eee;"><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td></tr>
            @if($contact->phone)
            <tr><td style="padding:8px; border-bottom:1px solid #eee; font-weight:bold; color:#555;">Teléfono:</td>
                <td style="padding:8px; border-bottom:1px solid #eee;">{{ $contact->phone }}</td></tr>
            @endif
            @if($contact->product_service_interest)
            <tr><td style="padding:8px; border-bottom:1px solid #eee; font-weight:bold; color:#555;">Interés:</td>
                <td style="padding:8px; border-bottom:1px solid #eee;">{{ $contact->product_service_interest }}</td></tr>
            @endif
            <tr><td style="padding:8px; font-weight:bold; color:#555; vertical-align:top;">Mensaje:</td>
                <td style="padding:8px; white-space:pre-line;">{{ $contact->message }}</td></tr>
        </table>
        <div style="margin-top:16px; padding:12px; background:#f8f9fa; border-radius:4px; font-size:13px; color:#666;">
            Consentimiento de newsletter: <strong>{{ $contact->newsletter_consent ? 'Sí' : 'No' }}</strong> &nbsp;|&nbsp;
            IP: {{ $contact->ip_address }} &nbsp;|&nbsp;
            Fecha: {{ $contact->created_at->format('d/m/Y H:i') }}
        </div>
    </div>
    <div style="background:#0a1929; padding:16px; text-align:center; color:#888; font-size:12px;">
        IGP Metales | Industrias Globales Paraguayas
    </div>
</div>
</body>
</html>
