<?php
/*
|--------------------------------------------------------------------------
| Rutas Web — Stokira Landing
|--------------------------------------------------------------------------
| Archivo: routes/web.php
|
| Define todas las rutas públicas del sitio.
|
| Rutas actuales:
|   GET  /              → LandingController@index  (landing principal)
|   POST /solicitud     → LandingController@solicitud (formulario de contacto)
|   GET  /terminos      → vista de términos de uso
|   GET  /privacidad    → vista de política de privacidad
|
| Para activar el envío real del formulario:
|   1. Descomentar la ruta POST /solicitud
|   2. Configurar MAIL_* en .env
|   3. Implementar LandingController@solicitud
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;

/*
|--------------------------------------------------------------------------
| Ruta principal — Landing page
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');


/*
|--------------------------------------------------------------------------
| Ruta de solicitud de acceso — Formulario de contacto
|--------------------------------------------------------------------------
| Recibe los datos del modal y envía un email de notificación.
| Requiere configurar MAIL_* variables en .env
|
| Para Hostinger con mail compartido, usualmente:
|   MAIL_MAILER=smtp
|   MAIL_HOST=mail.tudominio.com
|   MAIL_PORT=465
|   MAIL_USERNAME=hola@stokira.app
|   MAIL_PASSWORD=tu_password
|   MAIL_ENCRYPTION=ssl
|   MAIL_FROM_ADDRESS=hola@stokira.app
|   MAIL_FROM_NAME="Stokira"
|--------------------------------------------------------------------------
*/
Route::post('/solicitud', [LandingController::class, 'solicitud'])->name('solicitud');


/*
|--------------------------------------------------------------------------
| Páginas legales
|--------------------------------------------------------------------------
| Placeholder — crear las vistas cuando se redacten los textos legales.
| Por ahora redirigen a la landing. Cambiar por:
|   return view('terminos');
|   return view('privacidad');
|--------------------------------------------------------------------------
*/
Route::get('/terminos', function () {
    // TODO: reemplazar con view('terminos') cuando se redacte el texto
    return redirect('/');
})->name('terminos');

Route::get('/privacidad', function () {
    // TODO: reemplazar con view('privacidad') cuando se redacte el texto
    return redirect('/');
})->name('privacidad');
