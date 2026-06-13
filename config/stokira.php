<?php
/*
|--------------------------------------------------------------------------
| Configuración de Stokira
|--------------------------------------------------------------------------
| Archivo: config/stokira.php
|
| Centraliza todos los datos configurables del sitio.
| Editá los valores directamente acá, o sobreescribilos con variables
| de entorno en el archivo .env (recomendado para producción).
|
| Uso en Blade:   {{ config('stokira.contact_email') }}
| Uso en PHP:     config('stokira.whatsapp_number')
|--------------------------------------------------------------------------
*/

return [

    /*
    |----------------------------------------------------------------------
    | Información de contacto
    |----------------------------------------------------------------------
    | Datos visibles en el footer, botón de WhatsApp y CTA.
    | Se pueden sobreescribir con variables de entorno.
    */

    // Email de contacto (footer + formulario de solicitud)
    'contact_email' => env('STOKIRA_EMAIL', 'gattidev323@gmail.com'),

    // Número de WhatsApp en formato internacional sin el "+" ni espacios
    // 2364-626965 Argentina → 54 + 9 + 2364 + 626965 = 5492364626965
    'whatsapp_number' => env('STOKIRA_WHATSAPP', '5492364626965'),

    // Mensaje pre-cargado del botón de WhatsApp
    'whatsapp_message' => env('STOKIRA_WA_MSG', 'Hola, quiero saber más sobre Stokira'),

    // Horario de atención (se muestra en el footer)
    'horario' => 'Lun–Vie 9 a 18 hs',

    // País
    'pais' => '🇦🇷 Argentina',


    /*
    |----------------------------------------------------------------------
    | Precios
    |----------------------------------------------------------------------
    | Actualizá estos valores cuando cambien los precios.
    | Usados eventualmente si se quiere hacer la sección de precios dinámica.
    */

    'precios' => [
        'basico' => [
            'usd'  => 70,
            'desc' => 'hasta 3 usuarios',
        ],
        'pro' => [
            'usd'  => 100,
            'desc' => 'hasta 10 usuarios',
        ],
    ],

    // Valor de respaldo del dólar blue (ARS) si la API externa no responde.
    // Actualizar de tanto en tanto para que el fallback no quede desactualizado.
    'fallback_dolar_blue' => env('STOKIRA_FALLBACK_BLUE', 1450),


    /*
    |----------------------------------------------------------------------
    | SEO / Meta
    |----------------------------------------------------------------------
    */

    'seo' => [
        'title'       => 'Stokira — La evolución del stock',
        'description' => 'Sistema profesional de gestión de inventario para empresas argentinas. Controlá tu stock en tiempo real, recibí alertas automáticas y tomá decisiones con datos.',
        'og_image'    => '/og-image.png', // Imagen para compartir en redes sociales
    ],

];
