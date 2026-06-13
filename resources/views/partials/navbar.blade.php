{{--
|--------------------------------------------------------------------------
| Partial: Barra de Navegación Principal
|--------------------------------------------------------------------------
| Archivo: resources/views/partials/navbar.blade.php
|
| Navegación fija (position:fixed) con efecto glassmorphism.
| Se oscurece al hacer scroll (clase .scrolled añadida por JS).
| Incluye logo SVG animado, links de ancla y botón CTA.
--}}

<nav id="navbar">

    {{-- Logo: ícono SVG + nombre de marca + slogan --}}
    <a href="#" class="nav-logo">
        {{-- Logo SVG de Stokira: barra vertical + líneas diagonales + círculo central --}}
        <svg viewBox="0 0 56 56" width="36" height="36" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect x="10" y="8" width="11" height="40" rx="5.5" fill="#2563eb"/>
            <line x1="21" y1="28" x2="46" y2="9" stroke="#3b82f6" stroke-width="11" stroke-linecap="round"/>
            <line x1="36" y1="5" x2="47" y2="8" stroke="#93c5fd" stroke-width="3" stroke-linecap="round"/>
            <line x1="47" y1="8" x2="44" y2="19" stroke="#93c5fd" stroke-width="3" stroke-linecap="round"/>
            <line x1="21" y1="28" x2="46" y2="47" stroke="#1d4ed8" stroke-width="11" stroke-linecap="round"/>
            <circle cx="21" cy="28" r="9" fill="#1e3a8a"/>
            <circle cx="21" cy="28" r="5.5" fill="#3b82f6"/>
            <circle cx="21" cy="28" r="2.5" fill="#bfdbfe"/>
            <rect x="28" y="38" width="12" height="7" rx="2.5" fill="#1d4ed8" opacity=".5"/>
            <rect x="28" y="27" width="17" height="7" rx="2.5" fill="#2563eb" opacity=".45"/>
        </svg>
        <div>
            <div class="nav-logo-name">Stoki<span>ra</span></div>
            <div class="nav-logo-slogan">La evolución del stock</div>
        </div>
    </a>

    {{-- Links de navegación — solo visibles en desktop (>768px) --}}
    <div class="nav-links">
        <a href="#features"   class="nav-a">Funcionalidades</a>
        <a href="#how"        class="nav-a">Cómo funciona</a>
        <a href="#nosotros"   class="nav-a">Nosotros</a>
        <a href="#pricing"    class="nav-a">Precios</a>
        <a href="#faq"        class="nav-a">FAQ</a>
        <a href="#logo-story" class="nav-a">El Logo</a>

        {{-- CTA principal: abre el modal de solicitud --}}
        <button class="nav-cta" onclick="openModal()">Solicitar acceso</button>
    </div>

    {{-- Botón hamburguesa — solo visible en mobile (<768px) --}}
    <button class="hamburger" onclick="toggleMN()" aria-label="Abrir menú">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18" aria-hidden="true">
            <path d="M3 6h14M3 10h14M3 14h14"/>
        </svg>
    </button>

</nav>
