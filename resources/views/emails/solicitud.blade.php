<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nueva solicitud — Stokira</title>
    <style>
        /*
        | Email template: compatible con clientes de email (Gmail, Outlook, etc.)
        | El header usa tabla + estilos inline porque muchos clientes (Gmail
        | en particular) ignoran reglas de <style> aplicadas a <div>, sobre
        | todo "background". Las reglas de aquí abajo sirven solo como
        | fallback para clientes que sí respetan <style>.
        */
        body {
            margin: 0; padding: 0;
            background: #f4f6f9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .wrap  { max-width: 560px; margin: 32px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .slogan { font-size: 10px; color: #93a5c4; letter-spacing: 2.5px; text-transform: uppercase; margin-top: 10px; }
        .body  { padding: 32px; }
        .title { font-size: 20px; font-weight: 800; color: #111827; margin-bottom: 6px; }
        .sub   { font-size: 14px; color: #6b7280; margin-bottom: 28px; }
        .row   { display: flex; gap: 0; margin-bottom: 14px; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; }
        .lbl   { background: #f9fafb; padding: 12px 16px; font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: .05em; min-width: 110px; border-right: 1px solid #e5e7eb; display: flex; align-items: center; }
        .val   { padding: 12px 16px; font-size: 14px; color: #111827; flex: 1; word-break: break-word; }
        .plan-badge { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .plan-basico { background: #eff6ff; color: #2563eb; }
        .plan-pro    { background: #f0fdf4; color: #16a34a; }
        .msg-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px 16px; font-size: 14px; color: #374151; line-height: 1.7; margin-bottom: 24px; }
        .cta   { text-align: center; margin-top: 8px; }
        .btn   { display: inline-block; background: #2563eb; color: #fff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 700; }
        .foot  { background: #f9fafb; border-top: 1px solid #e5e7eb; padding: 18px 32px; text-align: center; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;">
<div class="wrap" style="max-width:560px;margin:32px auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.08);">

    {{-- Header con logo — tabla + bgcolor + estilos inline para compatibilidad con Gmail/Outlook --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#1a2236" style="background-color:#1a2236;">
        <tr>
            <td align="center" style="background-color:#1a2236;padding:28px 32px;">
                <img src="https://stokira.gattidev.com/images/stokira.png"
                     alt="Stokira"
                     width="160"
                     style="display:block;border:0;outline:none;text-decoration:none;max-width:160px;height:auto;margin:0 auto;" />
                <div class="slogan" style="font-size:10px;color:#93a5c4;letter-spacing:2.5px;text-transform:uppercase;margin-top:10px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;">
                    La evolución del stock
                </div>
            </td>
        </tr>
    </table>

    <div class="body">
        <div class="title">🚀 Nueva solicitud de acceso</div>
        <div class="sub">Alguien quiere usar Stokira. Respondé en menos de 24 hs.</div>

        {{-- Datos del solicitante --}}
        <div class="row">
            <div class="lbl">Nombre</div>
            <div class="val">{{ $name ?? '—' }}</div>
        </div>

        <div class="row">
            <div class="lbl">Empresa</div>
            <div class="val">{{ $company ?? '—' }}</div>
        </div>

        <div class="row">
            <div class="lbl">Email</div>
            <div class="val"><a href="mailto:{{ $email }}" style="color:#2563eb">{{ $email }}</a></div>
        </div>

        <div class="row">
            <div class="lbl">Teléfono</div>
            <div class="val">{{ $phone ?? '—' }}</div>
        </div>

        <div class="row">
            <div class="lbl">Plan</div>
            <div class="val">
                @if($plan ?? false)
                    <span class="plan-badge plan-{{ $plan }}">
                        {{ $plan === 'pro' ? '⭐ Pro' : 'Básico' }}
                    </span>
                @else
                    No especificado
                @endif
            </div>
        </div>

        @if(!empty($comentario))
        <div style="margin-bottom:14px">
            <div style="font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px">Mensaje</div>
            <div class="msg-box">{{ $comentario }}</div>
        </div>
        @endif

        {{-- CTA para responder rápido por WhatsApp --}}
        @if(!empty($phone))
        <div class="cta">
            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $phone) }}?text={{ urlencode('Hola ' . ($name ?? '') . ', te contactamos desde Stokira sobre tu solicitud de acceso.') }}"
               class="btn">
                Responder por WhatsApp →
            </a>
        </div>
        @else
        <div class="cta">
            <a href="mailto:{{ $email }}" class="btn">Responder por email →</a>
        </div>
        @endif
    </div>

    {{-- Footer del email --}}
    <div class="foot">
        Email automático generado por el formulario de <strong>stokira.app</strong><br>
        {{ now()->format('d/m/Y H:i') }} hs · Argentina
    </div>

</div>
</body>
</html>
