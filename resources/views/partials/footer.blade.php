{{--
|--------------------------------------------------------------------------
| Partial: Footer
|--------------------------------------------------------------------------
| Archivo: resources/views/partials/footer.blade.php
|
| Pie de página con 4 columnas: branding, producto, empresa y contacto.
| En mobile colapsa a 1 columna (CSS responsive).
|
| Cambios:
|   - Logo Stokira corregido (sin flecha, solo barra + círculo)
|   - Logo GattiDev agregado como desarrollador
|   - Email y WhatsApp configurables desde .env
--}}

<footer>
    <div class="footer-grid">

        {{-- Columna 1: Branding Stokira --}}
        <div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
                {{--
                    Logo Stokira simplificado para footer:
                    Solo barra vertical + círculo central (sin flecha ascendente).
                    Transmite identidad sin sobrecargar el footer.
                --}}
                <svg viewBox="0 0 56 56" width="30" height="30" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    {{-- Barra vertical izquierda --}}
                    <rect x="10" y="8" width="11" height="40" rx="5.5" fill="#2563eb"/>
                    {{-- Flecha ascendente (crecimiento) --}}
                    <line x1="21" y1="28" x2="46" y2="9" stroke="#3b82f6" stroke-width="11" stroke-linecap="round"/>
                    {{-- Punta de la flecha --}}
                    <line x1="36" y1="5" x2="47" y2="8" stroke="#93c5fd" stroke-width="3" stroke-linecap="round"/>
                    <line x1="47" y1="8" x2="44" y2="19" stroke="#93c5fd" stroke-width="3" stroke-linecap="round"/>
                    {{-- Línea diagonal hacia abajo (distribución) --}}
                    <line x1="21" y1="28" x2="46" y2="47" stroke="#1d4ed8" stroke-width="11" stroke-linecap="round"/>
                    {{-- Círculo central (núcleo del sistema) --}}
                    <circle cx="21" cy="28" r="9" fill="#1e3a8a"/>
                    <circle cx="21" cy="28" r="5.5" fill="#3b82f6"/>
                    <circle cx="21" cy="28" r="2.5" fill="#bfdbfe"/>
                </svg>
                <div>
                    <div class="footer-brand-name">Stoki<span>ra</span></div>
                    <div class="footer-brand-slogan">La evolución del stock</div>
                </div>
            </div>
            <p class="footer-brand-desc">
                Sistema profesional de gestión de inventario.
                Moderno, rápido y pensado para equipos que necesitan control real de su stock.
            </p>
        </div>

        {{-- Columna 2: Links del producto --}}
        <div>
            <div class="footer-col-title">Producto</div>
            <div class="footer-links">
                <a href="#features" class="footer-a">Funcionalidades</a>
                <a href="#how"      class="footer-a">Cómo funciona</a>
                <a href="#nosotros" class="footer-a">Nosotros</a>
                <a href="#pricing"  class="footer-a">Precios</a>
            </div>
        </div>

        {{-- Columna 3: Links empresa --}}
        <div>
            <div class="footer-col-title">Empresa</div>
            <div class="footer-links">
                <a href="#nosotros"    class="footer-a">Nosotros</a>
                <a href="#testimonios" class="footer-a">Testimonios</a>
                <a href="#faq"         class="footer-a">FAQ</a>
                <a href="#cta"         class="footer-a">Contacto</a>
            </div>
        </div>

        {{-- Columna 4: Datos de contacto --}}
        <div>
            <div class="footer-col-title">Contacto</div>
            <div class="footer-links">
                {{-- Email configurable desde .env → STOKIRA_EMAIL --}}
                <a href="mailto:{{ config('stokira.contact_email') }}" class="footer-a">
                    📧 {{ config('stokira.contact_email') }}
                </a>

                {{-- WhatsApp configurable desde .env → STOKIRA_WHATSAPP --}}
                <a class="footer-a"
                   href="https://wa.me/{{ config('stokira.whatsapp_number') }}?text={{ urlencode(config('stokira.whatsapp_message')) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   style="display:flex;align-items:center;gap:6px">
                    💬 WhatsApp <span style="font-size:11px;color:var(--ok);font-weight:700">↗</span>
                </a>

                <span class="footer-a" style="cursor:default">🕐 {{ config('stokira.horario') }}</span>
                <span class="footer-a" style="cursor:default">{{ config('stokira.pais') }}</span>
            </div>
        </div>

    </div>

    {{-- Línea inferior: copyright + logo GattiDev + links legales --}}
    <div class="footer-bottom">

        <span class="footer-copy">
            © {{ date('Y') }} Stokira. Todos los derechos reservados.
        </span>

        {{-- Logo GattiDev — desarrollador del sistema --}}
        <a href="https://gattidev.com"
           target="_blank"
           rel="noopener noreferrer"
           title="Desarrollado por GattiDev"
           style="display:flex;align-items:center;gap:8px;opacity:.7;transition:opacity .2s;text-decoration:none"
           onmouseover="this.style.opacity='1'"
           onmouseout="this.style.opacity='.7'">
            <span style="font-size:11px;color:var(--text-dim);letter-spacing:.05em">Desarrollado por</span>
            {{-- Logo GattiDev como imagen — archivo en public/images/gattidev-logo.png --}}
            <img src="/images/gattidev-logo.png"
                 alt="GattiDev"
                 height="22"
                 style="height:22px;width:auto;filter:brightness(.8) grayscale(.3);transition:filter .2s"
                 onmouseover="this.style.filter='brightness(1) grayscale(0)'"
                 onmouseout="this.style.filter='brightness(.8) grayscale(.3)'" />
        </a>

        <div class="footer-legal">
            <a href="{{ route('terminos') }}"   class="footer-a">Términos de uso</a>
            <a href="{{ route('privacidad') }}" class="footer-a">Privacidad</a>
        </div>

    </div>
</footer>
