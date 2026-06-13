{{--
|--------------------------------------------------------------------------
| Partial: Menú Mobile
|--------------------------------------------------------------------------
| Archivo: resources/views/partials/mobile-nav.blade.php
|
| Menú desplegable para pantallas mobile.
| Se posiciona debajo del navbar (top: 66px) y se muestra/oculta
| añadiendo/removiendo la clase .open mediante JS (toggleMN / closeMN).
--}}

<div class="mobile-nav" id="mnav" role="navigation" aria-label="Menú mobile">
    <a href="#features"   class="nav-a" onclick="closeMN()">Funcionalidades</a>
    <a href="#how"        class="nav-a" onclick="closeMN()">Cómo funciona</a>
    <a href="#nosotros"   class="nav-a" onclick="closeMN()">Nosotros</a>
    <a href="#pricing"    class="nav-a" onclick="closeMN()">Precios</a>
    <a href="#faq"        class="nav-a" onclick="closeMN()">FAQ</a>
    <a href="#logo-story" class="nav-a" onclick="closeMN()">El Logo</a>

    {{-- CTA mobile: abre modal y cierra el menú --}}
    <button class="nav-cta" onclick="openModal(); closeMN()">Solicitar acceso</button>
</div>
