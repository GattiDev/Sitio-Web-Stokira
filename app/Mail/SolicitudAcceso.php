<?php
/*
|--------------------------------------------------------------------------
| Mailable: SolicitudAcceso
|--------------------------------------------------------------------------
| Archivo: app/Mail/SolicitudAcceso.php
|
| Representa el email que se envía a Stokira cuando alguien completa
| el formulario de solicitud de acceso desde la landing.
|
| Usa la vista resources/views/emails/solicitud.blade.php como cuerpo HTML.
|--------------------------------------------------------------------------
*/

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SolicitudAcceso extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Datos del formulario recibidos desde el modal de la landing.
     * @var array
     */
    public array $datos;

    /**
     * Crea una nueva instancia del mensaje.
     *
     * @param array $datos — name, company, email, phone, plan, message
     */
    public function __construct(array $datos)
    {
        $this->datos = $datos;
    }

    /**
     * Define el remitente, destinatario y asunto del email.
     */
    public function envelope(): Envelope
    {
        // Nombre del remitente: muestra quién hizo la solicitud en lugar de
        // tu propio nombre/"me" en la bandeja de entrada (Gmail muestra "me"
        // cuando remitente y destinatario son la misma cuenta).
        $nombreSolicitante = $this->datos['name'] ?? null;
        $empresa           = $this->datos['company'] ?? null;

        $remitente = 'Stokira';
        if ($nombreSolicitante && $empresa) {
            $remitente = "Stokira — {$nombreSolicitante} ({$empresa})";
        } elseif ($nombreSolicitante) {
            $remitente = "Stokira — {$nombreSolicitante}";
        } elseif ($empresa) {
            $remitente = "Stokira — {$empresa}";
        }

        // Asunto dinámico: incluye el nombre/empresa para identificar
        // rápido la solicitud desde la bandeja de entrada.
        $asunto = '🚀 Nueva solicitud de acceso — Stokira';
        if ($nombreSolicitante) {
            $asunto .= " ({$nombreSolicitante})";
        }

        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address(
                config('mail.from.address'),
                $remitente,
            ),
            subject: $asunto,
            // replyTo: si el cliente completó email, permite responder directo
            replyTo: !empty($this->datos['email'])
                ? [$this->datos['email']]
                : [],
        );
    }

    /**
     * Define el contenido (vista Blade) del email.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.solicitud',
            with: $this->datos,
        );
    }
}
