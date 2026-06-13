{{--
|--------------------------------------------------------------------------
| Layout Principal — Stokira Landing
|--------------------------------------------------------------------------
| Archivo: resources/views/layouts/app.blade.php
|
| Este es el layout base que envuelve todas las vistas del sitio.
| Contiene el <head> con meta tags, fuentes y assets, y los @yield
| que permiten que cada vista hija inyecte su contenido.
|
| Uso en vistas hijas:
|   @extends('layouts.app')
|   @section('title', 'Título de la página')
|   @section('content') ... @endsection
--}}

<!DOCTYPE html>
<html lang="es">
<head>
    {{-- Codificación y viewport responsive --}}
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    {{-- Token CSRF para formularios y peticiones AJAX --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Título dinámico: cada vista puede sobreescribir con @section('title') --}}
    <title>@yield('title', config('app.name', 'Stokira')) — La evolución del stock</title>

    {{-- Meta descripción dinámica para SEO --}}
    <meta name="description" content="@yield('description', 'Stokira es un sistema profesional de gestión de inventario. Controlá tu stock en tiempo real, recibí alertas automáticas y tomá decisiones con datos.')" />

    {{-- Open Graph para redes sociales --}}
    <meta property="og:title" content="@yield('title', 'Stokira') — La evolución del stock" />
    <meta property="og:description" content="@yield('description', 'Sistema profesional de gestión de inventario.')" />
    <meta property="og:type" content="website" />

    {{-- Favicon del sitio — archivos en public/favicon.ico y public/favicon.svg --}}
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="alternate icon" href="/favicon.ico" />

    {{-- Precarga de dominio de Google Fonts para mejorar performance --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    {{-- Fuentes tipográficas:
         - Plus Jakarta Sans: fuente principal (UI/headings)
         - JetBrains Mono: fuente monoespaciada para SKUs y datos técnicos --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />

    {{-- Hoja de estilos principal compilada con Laravel Vite.
         En producción apunta al archivo versionado en /public/build/ --}}
    @vite(['resources/css/app.css'])

    {{-- Slot para estilos adicionales específicos de cada vista --}}
    @stack('styles')
</head>
<body>

    {{-- Menú hamburguesa para mobile, se muestra/oculta con JS --}}
    @include('partials.mobile-nav')

    {{-- Barra de navegación fija superior --}}
    @include('partials.navbar')

    {{-- Contenido principal: cada vista inyecta aquí su HTML --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer global del sitio --}}
    @include('partials.footer')

    {{-- Botón flotante de WhatsApp (FAB) —
         aparece en todas las páginas del sitio --}}
    @include('partials.whatsapp-fab')

    {{-- Modal de solicitud de acceso (compartido en todas las vistas) --}}
    @include('partials.modal')

    {{-- Script principal compilado con Vite --}}
    @vite(['resources/js/app.js'])

    {{-- Slot para scripts adicionales específicos de cada vista --}}
    @stack('scripts')

</body>
</html>
