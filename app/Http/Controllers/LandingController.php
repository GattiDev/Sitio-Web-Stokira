<?php
/*
|--------------------------------------------------------------------------
| LandingController
|--------------------------------------------------------------------------
| Archivo: app/Http/Controllers/LandingController.php
|
| Controlador para la landing page de Stokira.
|
| Métodos:
|   index()     → muestra la landing principal
|   solicitud() → procesa el formulario de contacto del modal
|--------------------------------------------------------------------------
*/

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Mail\SolicitudAcceso;

class LandingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | index()
    |--------------------------------------------------------------------------
    | Renderiza la landing page principal.
    | Pasa a la vista la configuración necesaria para los meta tags y CTAs,
    | además de la cotización actual del dólar blue para calcular los
    | precios en pesos de la sección de planes.
    */
    public function index()
    {
        return view('landing', [
            // Datos de SEO pasados a la vista (disponibles en @section('title'), etc.)
            'seoTitle'       => config('stokira.seo.title'),
            'seoDescription' => config('stokira.seo.description'),

            // Cotización del dólar blue (valor "venta"), usada en la
            // sección de precios para mostrar el equivalente en ARS.
            'dolarBlue'      => $this->getDolarBlue(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | getDolarBlue()
    |--------------------------------------------------------------------------
    | Obtiene la cotización de venta del dólar blue desde dolarapi.com
    | (gratuita, sin API key). El resultado se cachea por 30 minutos para
    | no golpear la API en cada visita y evitar que un fallo de red rompa
    | la carga de la landing.
    |
    | Si la API no responde, se usa un valor de respaldo configurado en
    | config/stokira.php (fallback_dolar_blue) para que los precios en ARS
    | nunca queden vacíos o en $0.
    |--------------------------------------------------------------------------
    */
    private function getDolarBlue(): float
    {
        return Cache::remember('dolar_blue_venta', now()->addMinutes(30), function () {
            try {
                $response = Http::timeout(5)->get('https://dolarapi.com/v1/dolares/blue');

                if ($response->successful() && isset($response->json()['venta'])) {
                    return (float) $response->json()['venta'];
                }
            } catch (\Exception $e) {
                Log::warning('No se pudo obtener la cotización del dólar blue: ' . $e->getMessage());
            }

            // Valor de respaldo si la API falla o no está disponible
            return (float) config('stokira.fallback_dolar_blue', 1450);
        });
    }


    /*
    |--------------------------------------------------------------------------
    | solicitud()
    |--------------------------------------------------------------------------
    | Procesa el formulario del modal de solicitud de acceso.
    |
    | Flujo:
    |   1. Valida los campos del formulario
    |   2. Envía email de notificación al equipo de Stokira
    |   3. Devuelve JSON de éxito o error para ser manejado por el JS del modal
    |
    | El frontend (app.js → submitModal()) debe ser actualizado para hacer
    | un fetch() real a esta ruta en lugar del mock actual.
    |
    | Ejemplo de fetch desde JS:
    |   fetch('/solicitud', {
    |     method: 'POST',
    |     headers: {
    |       'Content-Type': 'application/json',
    |       'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    |     },
    |     body: JSON.stringify({ name, company, email, phone, plan, message })
    |   })
    |--------------------------------------------------------------------------
    */
    public function solicitud(Request $request)
    {
        // ── Validación de campos ──────────────────────────────────────────
        $validated = $request->validate([
            'email'   => ['required', 'email', 'max:255'],
            'name'    => ['nullable', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:100'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'plan'    => ['nullable', 'in:basico,pro,'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        // ── Envío de email de notificación ───────────────────────────────
        try {
            // Renombramos 'message' a 'comentario' antes de pasarlo a la vista del
            // mail: Laravel inyecta automáticamente una variable $message (objeto
            // Illuminate\Mail\Message) en las vistas de Mailables, y si el array
            // 'with' también tiene una clave 'message', se produce un choque que
            // rompe el htmlspecialchars() en el blade.
            $datosMail = $validated;
            $datosMail['comentario'] = $datosMail['message'] ?? null;
            unset($datosMail['message']);

            // Enviar email al equipo usando el Mailable SolicitudAcceso
            // (app/Mail/SolicitudAcceso.php → resources/views/emails/solicitud.blade.php)
            Mail::to(config('stokira.contact_email'))
                ->send(new SolicitudAcceso($datosMail));

            // Log del evento para auditoría
            Log::info('Nueva solicitud de acceso a Stokira', [
                'email'   => $validated['email'],
                'plan'    => $validated['plan'] ?? 'no especificado',
                'company' => $validated['company'] ?? '—',
            ]);

            // Respuesta JSON exitosa para el modal
            return response()->json([
                'success' => true,
                'message' => '¡Solicitud enviada! Te contactamos en menos de 24 hs.',
            ]);

        } catch (\Exception $e) {
            // Log del error sin exponer detalles al cliente
            Log::error('Error al enviar solicitud Stokira: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Hubo un problema al enviar tu solicitud. Por favor escribinos directamente a '
                           . config('stokira.contact_email'),
            ], 500);
        }
    }
}
