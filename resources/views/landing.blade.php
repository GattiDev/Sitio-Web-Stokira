{{--
|--------------------------------------------------------------------------
| Vista Principal — Landing de Stokira
|--------------------------------------------------------------------------
| Archivo: resources/views/landing.blade.php
|
| Extiende el layout base y define todo el contenido de la landing page.
| Cada sección está comentada con su propósito y notas de mantenimiento.
|
| SECCIONES:
|   1.  Hero
|   2.  Preview del sistema (mockup de interfaz)
|   3.  Features (grilla de 9 funcionalidades)
|   4.  Cómo funciona (pasos + tabla visual)
|   5.  Nosotros (valores + filosofía)
|   6.  Testimonios
|   7.  Roles (Administrador / Empleado)
|   8.  Pricing (Básico vs Pro)
|   9.  FAQ (accordion)
|   10. Logo Story (interactivo)
|   11. CTA Final
--}}

@extends('layouts.app')

@section('title', 'Stokira')
@section('description', 'Stokira es un sistema profesional de gestión de inventario. Controlá tu stock en tiempo real, recibí alertas automáticas y tomá decisiones con datos.')

@section('content')

{{-- ═══════════════════════════════════════════════════════════════════════
     1. HERO
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="hero">

    {{-- Decoración de fondo --}}
    <div class="hero-grid"   aria-hidden="true"></div>
    <div class="hero-glow"   aria-hidden="true"></div>
    <div class="hero-glow2"  aria-hidden="true"></div>

    {{-- Badge "Sistema profesional..." --}}
    <div class="hero-badge">
        <div class="badge-dot" aria-hidden="true"></div>
        Sistema profesional de gestión de inventario
    </div>

    {{-- Título principal --}}
    <h1 class="hero-title">
        El stock de tu empresa,<br>
        <span class="accent">bajo control total.</span>
    </h1>

    {{-- Subtítulo descriptivo --}}
    <p class="hero-sub">
        Stokira es un sistema moderno, rápido y multiusuario para gestionar tu inventario.
        Monitoreá niveles en tiempo real, recibí alertas automáticas y tomá decisiones con datos reales.
    </p>

    {{-- Botones CTA --}}
    <div class="hero-btns">
        <button class="btn btn-primary" onclick="openModal()">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true">
                <path d="M10 2l2 5h5l-4 3 2 5-5-3-5 3 2-5-4-3h5z"/>
            </svg>
            Solicitar el sistema
        </button>
        <a href="#features" class="btn btn-ghost">
            Ver funcionalidades
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14" aria-hidden="true">
                <path d="M5 10h10M12 7l3 3-3 3"/>
            </svg>
        </a>
    </div>

    {{-- Estadísticas / social proof --}}
    <div class="hero-stats" aria-label="Estadísticas del sistema">
        <div>
            <div class="hstat-val">
                <span class="counter" data-target="248">0</span><span class="accent">+</span>
            </div>
            <div class="hstat-lbl">Productos gestionados</div>
        </div>
        <div class="hstat-sep" aria-hidden="true"></div>
        <div>
            <div class="hstat-val">100<span class="accent">%</span></div>
            <div class="hstat-lbl">Web · Sin instalación</div>
        </div>
        <div class="hstat-sep" aria-hidden="true"></div>
        <div>
            <div class="hstat-val"><span class="counter" data-target="3">0</span></div>
            <div class="hstat-lbl">Roles de usuario</div>
        </div>
        <div class="hstat-sep" aria-hidden="true"></div>
        <div>
            <div class="hstat-val">PDF</div>
            <div class="hstat-lbl">Reportes automáticos</div>
        </div>
    </div>

    {{-- Indicador de scroll --}}
    <div class="scroll-hint" aria-hidden="true">
        <span>Explorá</span>
        <div class="scroll-arrow">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15">
                <path d="M5 8l5 5 5-5"/>
            </svg>
        </div>
    </div>

</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     2. PREVIEW DEL SISTEMA
     Mockup visual de la interfaz de administración.
     ═══════════════════════════════════════════════════════════════════════ --}}
<div style="padding:0 clamp(16px,5vw,80px) 90px">
    <div class="preview-wrap reveal">
        <div class="preview-topglow" aria-hidden="true"></div>

        {{-- Frame estilo browser --}}
        <div class="preview-frame">

            {{-- Barra de título (botones + URL) --}}
            <div class="pbar" aria-hidden="true">
                <div class="pdot r"></div>
                <div class="pdot y"></div>
                <div class="pdot g"></div>
                <div class="purl">stokira.app / administrador.php</div>
                <div style="width:18px"></div>
            </div>

            {{-- Cuerpo: sidebar + contenido principal --}}
            <div class="pbody">

                {{-- Sidebar de navegación --}}
                <div class="psb" aria-label="Barra lateral del sistema">
                    <div class="psb-brand">
                        <div style="display:flex;align-items:center;gap:9px">
                            <svg viewBox="0 0 56 56" width="26" height="26" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect x="10" y="8" width="11" height="40" rx="5.5" fill="#2563eb"/>
                                <line x1="21" y1="28" x2="46" y2="9" stroke="#3b82f6" stroke-width="11" stroke-linecap="round"/>
                                <line x1="21" y1="28" x2="46" y2="47" stroke="#1d4ed8" stroke-width="11" stroke-linecap="round"/>
                                <circle cx="21" cy="28" r="5.5" fill="#3b82f6"/>
                                <circle cx="21" cy="28" r="2.5" fill="#bfdbfe"/>
                            </svg>
                            <div>
                                <div class="psb-name">Stoki<span>ra</span></div>
                                <div class="psb-slogan">La evolución del stock</div>
                            </div>
                        </div>
                    </div>
                    {{-- Ítems de navegación del mockup --}}
                    <div class="pnav active">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14" aria-hidden="true"><rect x="2" y="2" width="7" height="7" rx="1"/><rect x="11" y="2" width="7" height="7" rx="1"/><rect x="2" y="11" width="7" height="7" rx="1"/><rect x="11" y="11" width="7" height="7" rx="1"/></svg>
                        Dashboard
                    </div>
                    <div class="pnav">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14" aria-hidden="true"><path d="M2 5l8-3 8 3v8l-8 4-8-4V5z"/></svg>
                        Productos
                    </div>
                    <div class="pnav">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14" aria-hidden="true"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                        Proveedores
                    </div>
                    <div class="pnav">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14" aria-hidden="true"><path d="M4 16V8m4 8V4m4 12v-6m4 6v-3"/></svg>
                        Reportes
                    </div>
                    <div class="pnav">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14" aria-hidden="true"><circle cx="10" cy="8" r="4"/><path d="M2 18c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                        Empleados
                    </div>
                </div>

                {{-- Área principal del dashboard --}}
                <div class="pmain">

                    {{-- Grilla de 4 métricas --}}
                    <div class="psgrid">
                        <div class="ps b"><div class="ps-lbl">Total</div><div class="ps-val">248</div></div>
                        <div class="ps g"><div class="ps-lbl">Normal</div><div class="ps-val">189</div></div>
                        <div class="ps y"><div class="ps-lbl">Stock bajo</div><div class="ps-val">41</div></div>
                        <div class="ps r"><div class="ps-lbl">Críticos</div><div class="ps-val">18</div></div>
                    </div>

                    {{-- Tabla de alertas recientes --}}
                    <div class="ptable">
                        <div class="ptable-head">
                            <span class="ptable-title">Alertas recientes</span>
                            <span class="bsm crit">18 críticos</span>
                        </div>
                        <div class="ptr hdr">
                            <span>Producto</span><span>Stock</span><span>Estado</span><span>Proveedor</span>
                        </div>
                        <div class="ptr">
                            <span><div class="pn">Laptop Dell XPS 13</div><div class="psk">LPT-001</div></span>
                            <span style="font-family:var(--mono);color:var(--crit);font-size:11px">0</span>
                            <span><div class="bsm crit">Sin stock</div></span>
                            <span style="font-size:10.5px;color:var(--text-sub)">TechPro S.A.</span>
                        </div>
                        <div class="ptr">
                            <span><div class="pn">Monitor LG 27"</div><div class="psk">MON-014</div></span>
                            <span style="font-family:var(--mono);color:var(--low);font-size:11px">3</span>
                            <span><div class="bsm low">Stock bajo</div></span>
                            <span style="font-size:10.5px;color:var(--text-sub)">Importec</span>
                        </div>
                        <div class="ptr">
                            <span><div class="pn">Teclado Mecánico K70</div><div class="psk">TEC-022</div></span>
                            <span style="font-family:var(--mono);color:var(--ok);font-size:11px">24</span>
                            <span><div class="bsm ok">Normal</div></span>
                            <span style="font-size:10.5px;color:var(--text-sub)">GadgetStore</span>
                        </div>
                    </div>

                </div>{{-- /pmain --}}
            </div>{{-- /pbody --}}
        </div>{{-- /preview-frame --}}
    </div>{{-- /preview-wrap --}}
</div>


{{-- ═══════════════════════════════════════════════════════════════════════
     3. FEATURES — Grilla de funcionalidades
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="features" class="sec" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="inner">

        {{-- Encabezado de sección --}}
        <div class="tc reveal" style="max-width:680px;margin:0 auto 0">
            <div class="sec-lbl c">Funcionalidades</div>
            <h2 class="h2">Todo lo que necesitás para gestionar tu inventario</h2>
            <p class="sub" style="margin:0 auto">
                Un sistema completo, pensado para equipos reales, con herramientas que
                simplifican el trabajo diario y eliminan errores manuales.
            </p>
        </div>

        {{-- Grilla de 9 features --}}
        <div class="feat-grid">

            <div class="fc reveal">
                <div class="fci">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><rect x="2" y="2" width="7" height="7" rx="1"/><rect x="11" y="2" width="7" height="7" rx="1"/><rect x="2" y="11" width="7" height="7" rx="1"/><rect x="11" y="11" width="7" height="7" rx="1"/></svg>
                </div>
                <div class="fc-title">Dashboard en tiempo real</div>
                <p class="fc-desc">Visualizá de un vistazo el estado completo de tu inventario: total de productos, stock normal, bajo y crítico. Métricas actualizadas al instante sin recargar la página.</p>
            </div>

            <div class="fc reveal">
                <div class="fci r">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><circle cx="10" cy="10" r="8"/><line x1="10" y1="6" x2="10" y2="11"/><circle cx="10" cy="14" r="1" fill="currentColor"/></svg>
                </div>
                <div class="fc-title">Alertas automáticas de stock</div>
                <p class="fc-desc">El sistema detecta productos con stock bajo o crítico y genera alertas visuales con código de colores semáforo para que tu equipo sepa exactamente dónde actuar.</p>
            </div>

            <div class="fc reveal">
                <div class="fci g">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                </div>
                <div class="fc-title">Gestión de proveedores</div>
                <p class="fc-desc">Registrá proveedores con datos de contacto completos. Asociá productos a cada uno para identificar de dónde reponer rápidamente cuando el stock cae a niveles críticos.</p>
            </div>

            <div class="fc reveal">
                <div class="fci y">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><path d="M4 4h12v2H4zM4 9h12v2H4zM4 14h9v2H4z"/></svg>
                </div>
                <div class="fc-title">Reportes PDF en un clic</div>
                <p class="fc-desc">Exportá reportes detallados de stock crítico organizados por proveedor, listados de productos y registros de movimientos. Listos para imprimir, compartir o archivar.</p>
            </div>

            <div class="fc reveal">
                <div class="fci">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><path d="M9 19V6l-7 7h18l-7-7v13"/></svg>
                </div>
                <div class="fc-title">Reposición con historial</div>
                <p class="fc-desc">Registrá reposiciones de stock con trazabilidad completa. Cada movimiento queda logueado con usuario, fecha y cantidad para tener control y auditoría total de la operación.</p>
            </div>

            <div class="fc reveal">
                <div class="fci">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><path d="M4 16V8m4 8V4m4 12v-6m4 6v-3"/></svg>
                </div>
                <div class="fc-title">Categorías y filtros avanzados</div>
                <p class="fc-desc">Organizá tu inventario con categorías personalizadas. Filtrá y buscá productos por nombre, SKU, categoría o estado en segundos. Sin paginaciones infinitas ni tablas lentas.</p>
            </div>

            <div class="fc reveal">
                <div class="fci g">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><path d="M3 17l4-8 4 3 3-6 3 5"/></svg>
                </div>
                <div class="fc-title">Importación masiva por CSV</div>
                <p class="fc-desc">Cargá cientos de productos en segundos importando un archivo CSV. El sistema valida los datos, detecta errores y los organiza automáticamente. Horas de carga manual ahorradas.</p>
            </div>

            <div class="fc reveal">
                <div class="fci">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><circle cx="10" cy="8" r="4"/><path d="M2 18c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                </div>
                <div class="fc-title">Roles y permisos multiusuario</div>
                <p class="fc-desc">Sistema de roles con Administrador y Empleado. Cada usuario ve y opera exactamente lo que le corresponde. Seguridad y control sin complicaciones.</p>
            </div>

            <div class="fc reveal">
                <div class="fci p">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21" aria-hidden="true"><path d="M10 2a8 8 0 100 16A8 8 0 0010 2z"/><path d="M10 6v4l3 3"/></svg>
                </div>
                <div class="fc-title">Log de errores y auditoría</div>
                <p class="fc-desc">Registros completos de actividad del sistema. El administrador puede revisar cambios, detectar inconsistencias y mantener control total sobre cada operación realizada.</p>
            </div>

        </div>{{-- /feat-grid --}}
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     4. CÓMO FUNCIONA
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="how" class="sec">
    <div class="inner">
        <div class="how-grid">

            {{-- Columna izquierda: pasos --}}
            <div>
                <div class="sec-lbl reveal">Cómo funciona</div>
                <h2 class="h2 reveal">De cero a control total en minutos</h2>
                <p class="sub reveal" style="margin-bottom:36px">
                    100% web, sin instalaciones ni servidores propios.
                    Stokira funciona desde cualquier dispositivo con navegador.
                </p>

                <div class="how-step reveal">
                    <div class="how-num">1</div>
                    <div>
                        <div class="how-t">Configurás tu cuenta</div>
                        <p class="how-d">El administrador configura el sistema: crea categorías, carga proveedores y define los umbrales de stock mínimo por producto según la operación.</p>
                    </div>
                </div>

                <div class="how-step reveal">
                    <div class="how-num">2</div>
                    <div>
                        <div class="how-t">Cargás tu inventario</div>
                        <p class="how-d">Importá desde CSV o cargá manualmente. Stokira valida los datos y organiza todo automáticamente con SKU, categoría y proveedor asignado.</p>
                    </div>
                </div>

                <div class="how-step reveal">
                    <div class="how-num">3</div>
                    <div>
                        <div class="how-t">Tu equipo opera el sistema</div>
                        <p class="how-d">Los empleados registran movimientos y reposiciones. El administrador monitorea todo desde el dashboard con visión completa en tiempo real.</p>
                    </div>
                </div>

                <div class="how-step reveal">
                    <div class="how-num">4</div>
                    <div>
                        <div class="how-t">Tomás decisiones con datos</div>
                        <p class="how-d">Generá reportes PDF, respondé a alertas críticas a tiempo y nunca más te quedes sin stock sin saberlo.</p>
                    </div>
                </div>
            </div>

            {{-- Columna derecha: tabla visual (se oculta en tablet/mobile) --}}
            <div class="how-vis reveal">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
                    <span style="font-size:13px;font-weight:700">Vista de productos — en vivo</span>
                    <span style="font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;background:var(--ok-bg);color:var(--ok);border:1px solid var(--ok-b)">● Activo</span>
                </div>
                <table class="mt">
                    <thead>
                        <tr>
                            <th>Producto / SKU</th>
                            <th>Stock</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><div class="pn">Impresora HP LaserJet</div><div class="psk">IMP-003</div></td>
                            <td><div class="bw"><div class="bar"><div class="bf ok" style="width:85%"></div></div><span style="font-size:11.5px;font-family:var(--mono);color:var(--ok);min-width:20px">34</span></div></td>
                            <td><div class="bsm ok">Normal</div></td>
                        </tr>
                        <tr>
                            <td><div class="pn">Mouse Logitech MX</div><div class="psk">MSE-017</div></td>
                            <td><div class="bw"><div class="bar"><div class="bf low" style="width:20%"></div></div><span style="font-size:11.5px;font-family:var(--mono);color:var(--low);min-width:20px">4</span></div></td>
                            <td><div class="bsm low">Bajo</div></td>
                        </tr>
                        <tr>
                            <td><div class="pn">Webcam Logitech C920</div><div class="psk">WBC-009</div></td>
                            <td><div class="bw"><div class="bar"><div class="bf crit" style="width:3%"></div></div><span style="font-size:11.5px;font-family:var(--mono);color:var(--crit);min-width:20px">0</span></div></td>
                            <td><div class="bsm crit">Crítico</div></td>
                        </tr>
                    </tbody>
                </table>
                <div class="malert">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14" style="flex-shrink:0" aria-hidden="true"><circle cx="10" cy="10" r="8"/><line x1="10" y1="6" x2="10" y2="11"/><circle cx="10" cy="14" r="1" fill="currentColor"/></svg>
                    Webcam Logitech C920 — sin stock. Contactar proveedor inmediatamente.
                </div>
            </div>

        </div>{{-- /how-grid --}}
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     5. NOSOTROS
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="nosotros" class="sec" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="inner">
        <div class="nos-grid">

            {{-- Columna izquierda: valores --}}
            <div>
                <div class="sec-lbl reveal">Quiénes somos</div>
                <h2 class="h2 reveal">Hacemos software que<br>realmente se usa</h2>
                <p class="sub reveal">
                    Somos un equipo de desarrolladores con más de 10 años de experiencia
                    construyendo herramientas que resuelven problemas reales. No vendemos promesas:
                    entregamos sistemas que funcionan desde el primer día.
                </p>

                <div class="nos-vals">
                    <div class="nos-val reveal">
                        <div class="nos-val-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><path d="M10 2l2 5h5l-4 3 2 5-5-3-5 3 2-5-4-3h5z"/></svg></div>
                        <div>
                            <div class="nos-val-t">Obsesionados con la calidad</div>
                            <p class="nos-val-d">Cada línea de código pasa por revisión. No entregamos algo que no usaríamos nosotros mismos. La calidad no es una opción, es el estándar mínimo.</p>
                        </div>
                    </div>
                    <div class="nos-val reveal">
                        <div class="nos-val-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><path d="M13 10h4l-7 8-7-8h4V2h6v8z"/></svg></div>
                        <div>
                            <div class="nos-val-t">Entrega y soporte reales</div>
                            <p class="nos-val-d">Configuramos el sistema en tu infraestructura, capacitamos a tu equipo y te acompañamos post-implementación. No desaparecemos después de la venta.</p>
                        </div>
                    </div>
                    <div class="nos-val reveal">
                        <div class="nos-val-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><path d="M9 12H5a3 3 0 010-6h1M11 8h4a3 3 0 010 6h-1M8 10h4"/></svg></div>
                        <div>
                            <div class="nos-val-t">Construido escuchando empresas reales</div>
                            <p class="nos-val-d">Stokira nació de hablar con dueños, gerentes y operarios que perdían dinero por falta de control en su inventario. Cada feature existe porque alguien lo necesitó.</p>
                        </div>
                    </div>
                    <div class="nos-val reveal">
                        <div class="nos-val-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><path d="M12 2c0 4-4 6-4 10h8c0-4-4-6-4-10z"/><path d="M8 18h8M9 15h6"/></svg></div>
                        <div>
                            <div class="nos-val-t">Siempre en evolución</div>
                            <p class="nos-val-d">No entregamos el sistema y nos olvidamos. Lanzamos mejoras continuas y escuchamos el feedback de cada cliente. Stokira crece junto con tu negocio.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Columna derecha: tarjeta de filosofía --}}
            <div>
                <div class="nos-card reveal">
                    <div class="nos-card-label">Nuestra filosofía</div>
                    <p class="nos-manifesto">
                        "El inventario mal gestionado no es solo un problema operativo — es
                        <span>dinero que se evapora todos los días</span> sin que nadie lo vea."
                    </p>
                    <p class="nos-body">
                        Stokira nació para cambiar eso. Creemos que cualquier empresa, sin importar su tamaño,
                        merece tener visibilidad real de su stock, herramientas profesionales y la tranquilidad
                        de saber que nada se pierde en un Excel desactualizado o en una libreta en el depósito.
                        <br><br>
                        Somos desarrolladores que entienden negocios, no solo código. Por eso Stokira no es solo
                        un sistema bonito — es una herramienta que reduce pérdidas, mejora la toma de decisiones
                        y libera tiempo de tu equipo para tareas que realmente generan valor.
                    </p>

                    {{-- Los 4 pilares --}}
                    <div class="nos-pillars">
                        <div class="nos-pillar">
                            <div class="nos-pillar-num">01 / Simplicidad</div>
                            <div class="nos-pillar-t">Fácil de usar</div>
                            <p class="nos-pillar-d">Interfaz diseñada para que cualquier persona pueda operar el sistema desde el primer día, sin manuales complicados.</p>
                        </div>
                        <div class="nos-pillar">
                            <div class="nos-pillar-num">02 / Seguridad</div>
                            <div class="nos-pillar-t">Datos protegidos</div>
                            <p class="nos-pillar-d">Autenticación robusta, control de sesiones, roles de acceso y validación en cada operación del sistema.</p>
                        </div>
                        <div class="nos-pillar">
                            <div class="nos-pillar-num">03 / Velocidad</div>
                            <div class="nos-pillar-t">Sin esperas</div>
                            <p class="nos-pillar-d">Arquitectura optimizada para responder en milisegundos, incluso con miles de productos cargados.</p>
                        </div>
                        <div class="nos-pillar">
                            <div class="nos-pillar-num">04 / Evolución</div>
                            <div class="nos-pillar-t">Siempre mejorando</div>
                            <p class="nos-pillar-d">Nuevas funcionalidades continuas. Stokira crece con tus necesidades y con lo que pide la industria.</p>
                        </div>
                    </div>

                    {{-- Stack tecnológico --}}
                    <div class="tech-label">Stack tecnológico</div>
                    <div class="tech-badges">
                        <span class="tbadge">PHP 8</span>
                        <span class="tbadge">MySQL</span>
                        <span class="tbadge">JS ES6+</span>
                        <span class="tbadge">CSS3</span>
                        <span class="tbadge">PDFLib</span>
                        <span class="tbadge">100% Web</span>
                    </div>
                </div>
            </div>

        </div>{{-- /nos-grid --}}
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     6. TESTIMONIOS
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="testimonios" class="sec">
    <div class="inner">

        <div class="tc reveal" style="max-width:620px;margin:0 auto 0">
            <div class="sec-lbl c">Testimonios</div>
            <h2 class="h2">Lo que dicen quienes ya lo usan</h2>
            <p class="sub">Empresas que dejaron de perder dinero por falta de control en su inventario.</p>
        </div>

        <div class="tgrid">

            <div class="tc-card reveal">
                <div class="tc-stars" aria-label="5 estrellas">★★★★★</div>
                <p class="tc-q">Antes manejábamos el stock en Excel y siempre había diferencias. Con Stokira las alertas nos avisan antes de que se acabe un producto. Cambiamos completamente cómo operamos.</p>
                <div class="tc-author">
                    <div class="tc-avatar" style="background:#2563eb" aria-hidden="true">MR</div>
                    <div>
                        <div class="tc-name">Marcos Rodríguez</div>
                        <div class="tc-role">Gerente de Operaciones · Distribuidora Norte</div>
                    </div>
                </div>
                <div class="tc-badge-ok">Cliente activo</div>
            </div>

            <div class="tc-card reveal">
                <div class="tc-stars" aria-label="5 estrellas">★★★★★</div>
                <p class="tc-q">La importación por CSV nos ahorró una semana entera de carga. Teníamos 800 productos y en menos de 5 minutos estaban todos en el sistema, organizados y listos para operar.</p>
                <div class="tc-author">
                    <div class="tc-avatar" style="background:#059669" aria-hidden="true">LF</div>
                    <div>
                        <div class="tc-name">Laura Fernández</div>
                        <div class="tc-role">Dueña · Ferretería Industrial LF</div>
                    </div>
                </div>
                <div class="tc-badge-ok">Cliente activo</div>
            </div>

            <div class="tc-card reveal">
                <div class="tc-stars" aria-label="5 estrellas">★★★★★</div>
                <p class="tc-q">El sistema de roles es justo lo que necesitábamos. Los empleados cargan movimientos, yo como admin veo todo sin que nadie pueda tocar lo que no debe. Muy profesional y confiable.</p>
                <div class="tc-author">
                    <div class="tc-avatar" style="background:#7c3aed" aria-hidden="true">DM</div>
                    <div>
                        <div class="tc-name">Diego Méndez</div>
                        <div class="tc-role">Director · Tech Solutions S.R.L.</div>
                    </div>
                </div>
                <div class="tc-badge-ok">Cliente activo</div>
            </div>

        </div>{{-- /tgrid --}}
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     7. ROLES
     ═══════════════════════════════════════════════════════════════════════ --}}
<section class="sec" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="inner">

        <div class="reveal">
            <div class="sec-lbl">Para tu equipo</div>
            <h2 class="h2">Un sistema adaptado a cada rol</h2>
            <p class="sub">
                Stokira adapta la experiencia según el usuario. Cada persona ve y opera exactamente lo que
                necesita para hacer bien su trabajo, sin accesos indebidos.
            </p>
        </div>

        <div class="role-grid">

            {{-- Rol: Administrador --}}
            <div class="role-card reveal">
                <div class="role-emoji" aria-hidden="true">🛡️</div>
                <div class="role-t">Administrador</div>
                <p class="role-d">Control total del sistema. Configurá, monitoreá y tomá decisiones con visión completa del inventario y del equipo.</p>
                <div class="role-perks">
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Dashboard completo con todas las métricas</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Alta, baja y edición de productos y categorías</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Gestión de proveedores y contactos</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Exportación de reportes PDF detallados</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Administración de usuarios y permisos</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Log de errores y auditoría completa</div>
                </div>
            </div>

            {{-- Rol: Empleado --}}
            <div class="role-card reveal">
                <div class="role-emoji" aria-hidden="true">👤</div>
                <div class="role-t">Empleado</div>
                <p class="role-d">Interfaz simplificada enfocada en las tareas operativas diarias. Consultar stock, registrar movimientos y reponer con agilidad.</p>
                <div class="role-perks">
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Vista de inventario en tiempo real</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Registro de reposiciones de stock</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Consulta de productos y categorías</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Búsqueda rápida por nombre o SKU</div>
                    <div class="perk"><div class="perk-dot" aria-hidden="true"></div>Vista de alertas y productos críticos</div>
                </div>
            </div>

        </div>{{-- /role-grid --}}
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     8. PRICING
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="pricing" class="sec">
    <div class="inner">

        <div class="tc reveal" style="max-width:680px;margin:0 auto 48px">
            <div class="sec-lbl c">Precios</div>
            <h2 class="h2">Planes para cada tamaño de negocio</h2>
            <p class="sub">Hosting, copia de seguridad y actualizaciones incluidas. Sin costos ocultos. Sin contratos de permanencia.</p>
        </div>

        {{-- Comparativa de planes --}}
        <div class="pc-wrap reveal">

            {{-- Plan Básico --}}
            <div class="pc-card">
                <div class="pc-top">
                    <div class="pc-label">Básico</div>
                    <div class="pc-for">Pequeños comercios · Revendedores · Importadores</div>
                    <div class="pc-price-block">
                        <div class="pc-usd">U$D 70 <span>/mes</span></div>
                    </div>
                    <button class="pc-btn pc-btn-ghost" onclick="openModal()">Solicitar plan Básico</button>
                </div>
                <div class="pc-divider"></div>
                <div class="pc-feats">
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Hasta <strong>500 productos</strong></span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span><strong>3 usuarios</strong> — 1 admin + 2 empleados</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Dashboard + alertas automáticas de stock</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Reportes PDF básicos</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Importación masiva desde CSV</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Gestión de proveedores y categorías</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span><strong>Hosting</strong> en subdominio propio</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span><strong>Backup semanal</strong> automático</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Actualizaciones del sistema incluidas</span></div>
                    <div class="pc-feat pc-feat-no"><span class="pci no">–</span><span>Soporte por WhatsApp</span></div>
                    <div class="pc-feat pc-feat-no"><span class="pci no">–</span><span>Modificaciones menores incluidas</span></div>
                    <div class="pc-feat pc-feat-no"><span class="pci no">–</span><span>Backup diario</span></div>
                </div>
            </div>

            {{-- Divisor VS --}}
            <div class="pc-vs" aria-hidden="true">
                <div class="pc-vs-line"></div>
                <div class="pc-vs-dot">vs</div>
                <div class="pc-vs-line"></div>
            </div>

            {{-- Plan Pro --}}
            <div class="pc-card pc-card-pro">
                <div class="pc-pop-ring" aria-hidden="true"></div>
                <div class="pc-top">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:4px">
                        <div class="pc-label" style="color:var(--blue)">Pro</div>
                        <div class="pc-badge-pro">⭐ Recomendado</div>
                    </div>
                    <div class="pc-for" style="color:var(--text-sub)">Distribuidoras · Importadores · Equipos con empleados</div>
                    <div class="pc-price-block">
                        <div class="pc-usd" style="color:var(--blue)">U$D 100 <span>/mes</span></div>
                    </div>
                    <button class="pc-btn pc-btn-primary" onclick="openModal()">Solicitar plan Pro</button>
                </div>
                <div class="pc-divider" style="border-color:rgba(59,130,246,.2)"></div>
                <div class="pc-feats">
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Productos <strong>ilimitados</strong></span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span><strong>10 usuarios</strong> — admins + empleados</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Dashboard + alertas avanzadas de stock</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Reportes PDF completos + exportación</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Importación masiva desde CSV</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Gestión de proveedores y categorías</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span><strong>Hosting</strong> con dominio personalizado</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span><strong>Backup semanal</strong> automático</span></div>
                    <div class="pc-feat"><span class="pci yes">✓</span><span>Actualizaciones del sistema incluidas</span></div>
                    <div class="pc-feat pc-feat-pro"><span class="pci pro">+</span><span><strong>Soporte prioritario</strong> por WhatsApp</span></div>
                    <div class="pc-feat pc-feat-pro"><span class="pci pro">+</span><span><strong>Modificaciones menores</strong> incluidas</span></div>
                    <div class="pc-feat pc-feat-pro"><span class="pci pro">+</span><span><strong>Backup diario</strong> automático</span></div>
                </div>
            </div>

        </div>{{-- /pc-wrap --}}

        {{-- Nota al pie del pricing --}}
        <div class="pc-footnote reveal">
            <div class="pc-fn-items">
                <div class="pc-fn-item">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="16" height="16" aria-hidden="true"><path d="M10 2a8 8 0 100 16A8 8 0 0010 2zm0 4v4l3 3"/></svg>
                    Configuración inicial incluida · sistema en marcha en 1–3 días
                </div>
                <div class="pc-fn-sep" aria-hidden="true"></div>
                <div class="pc-fn-item">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="16" height="16" aria-hidden="true"><path d="M12 2c-1 3-4 4-4 8h8c0-4-3-5-4-8z"/><path d="M8 18h8M9 15h6"/></svg>
                    Precio en USD indexado al dólar blue · se revisa cada 6 meses
                </div>
                <div class="pc-fn-sep" aria-hidden="true"></div>
                <div class="pc-fn-item">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="16" height="16" aria-hidden="true"><path d="M9 12H5a3 3 0 010-6h1M11 8h4a3 3 0 010 6h-1M8 10h4"/></svg>
                    Sin permanencia mínima · cancelás cuando querés
                </div>
            </div>
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     9. FAQ
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="faq" class="sec" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="inner">

        <div class="tc reveal" style="max-width:600px;margin:0 auto 0">
            <div class="sec-lbl c">FAQ</div>
            <h2 class="h2">Todo lo que necesitás saber</h2>
            <p class="sub">Respondemos las dudas más comunes antes de que las tengas.</p>
        </div>

        <div class="faq-grid">

            {{-- Cada .faq-item tiene onclick="toggleFaq(this)" para el accordion --}}

            <div class="faq-item reveal" onclick="toggleFaq(this)">
                <div class="faq-q"><span class="faq-q-t">¿Stokira necesita instalación?</span><div class="faq-ico"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11" aria-hidden="true"><path d="M6 2v8M2 6h8"/></svg></div></div>
                <div class="faq-a"><p class="faq-a-t">No. Stokira es 100% web y funciona desde cualquier navegador moderno en computadoras, tablets y celulares. No requiere descargar ni instalar ningún programa. Solo necesitás conexión a internet y acceso a la URL donde esté alojado el sistema.</p></div>
            </div>

            <div class="faq-item reveal" onclick="toggleFaq(this)">
                <div class="faq-q"><span class="faq-q-t">¿Cuánto tarda la implementación?</span><div class="faq-ico"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11" aria-hidden="true"><path d="M6 2v8M2 6h8"/></svg></div></div>
                <div class="faq-a"><p class="faq-a-t">La puesta en marcha inicial tarda entre 1 y 3 días hábiles, dependiendo de la cantidad de datos a migrar y la infraestructura disponible. Nosotros nos encargamos de toda la configuración técnica. Tu equipo puede empezar a operar el mismo día que el sistema queda en línea.</p></div>
            </div>

            <div class="faq-item reveal" onclick="toggleFaq(this)">
                <div class="faq-q"><span class="faq-q-t">¿Dónde se alojan mis datos?</span><div class="faq-ico"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11" aria-hidden="true"><path d="M6 2v8M2 6h8"/></svg></div></div>
                <div class="faq-a"><p class="faq-a-t">Dependiendo del plan, podés optar por hosting en nuestra infraestructura o instalación en tu propio servidor. En todos los casos, tus datos son tuyos y podés exportarlos cuando quieras. Consultanos por opciones de instalación en servidor propio.</p></div>
            </div>

            <div class="faq-item reveal" onclick="toggleFaq(this)">
                <div class="faq-q"><span class="faq-q-t">¿Puedo importar mis productos actuales?</span><div class="faq-ico"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11" aria-hidden="true"><path d="M6 2v8M2 6h8"/></svg></div></div>
                <div class="faq-a"><p class="faq-a-t">Sí. Stokira soporta importación masiva desde archivos CSV. Si tenés tu inventario en Excel o en otra planilla, lo exportás como CSV y lo cargás en el sistema. Incluimos una plantilla modelo para facilitar el proceso. El sistema valida los datos antes de importar para evitar errores.</p></div>
            </div>

            <div class="faq-item reveal" onclick="toggleFaq(this)">
                <div class="faq-q"><span class="faq-q-t">¿Qué pasa si necesito más usuarios?</span><div class="faq-ico"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11" aria-hidden="true"><path d="M6 2v8M2 6h8"/></svg></div></div>
                <div class="faq-a"><p class="faq-a-t">Podés hacer upgrade al plan superior en cualquier momento. También podemos cotizarte usuarios adicionales sin necesidad de cambiar de plan si tu necesidad es puntual. Contactanos y buscamos la solución más conveniente para tu caso, sin costos sorpresa.</p></div>
            </div>

            <div class="faq-item reveal" onclick="toggleFaq(this)">
                <div class="faq-q"><span class="faq-q-t">¿Qué soporte incluye cada plan?</span><div class="faq-ico"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11" aria-hidden="true"><path d="M6 2v8M2 6h8"/></svg></div></div>
                <div class="faq-a"><p class="faq-a-t">Básico incluye soporte por email con respuesta en 48 hs hábiles. Pro incluye soporte prioritario por WhatsApp con respuesta en el día. Todos los planes incluyen acompañamiento post-implementación para que tu equipo opere sin problemas desde el día uno.</p></div>
            </div>

            <div class="faq-item reveal" onclick="toggleFaq(this)">
                <div class="faq-q"><span class="faq-q-t">¿Funciona en celular o tablet?</span><div class="faq-ico"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11" aria-hidden="true"><path d="M6 2v8M2 6h8"/></svg></div></div>
                <div class="faq-a"><p class="faq-a-t">Sí. Stokira tiene diseño responsive y funciona correctamente en smartphones y tablets desde el navegador. No requiere app nativa. Los empleados pueden consultar y registrar movimientos desde cualquier dispositivo en el depósito o en el local, sin perder funcionalidades.</p></div>
            </div>

            <div class="faq-item reveal" onclick="toggleFaq(this)">
                <div class="faq-q"><span class="faq-q-t">¿Cómo se calcula el precio mensual en pesos?</span><div class="faq-ico"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11" aria-hidden="true"><path d="M6 2v8M2 6h8"/></svg></div></div>
                <div class="faq-a"><p class="faq-a-t">El precio base está fijado en dólares (U$D 70 para Básico, U$D 100 para Pro) y se cobra en pesos al tipo de cambio dólar blue del día de vencimiento. Así el valor del servicio se mantiene estable sin importar la inflación. El precio en dólares se revisa cada 6 meses según evolución del mercado y se notifica con 30 días de anticipación.</p></div>
            </div>

        </div>{{-- /faq-grid --}}
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     10. LOGO STORY — Sección interactiva
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="logo-story">
    <div class="ls-bg" aria-hidden="true"></div>
    <div class="ls-inner">

        {{-- Encabezado --}}
        <div class="ls-hdr reveal">
            <div class="sec-lbl c">Identidad visual</div>
            <h2 class="h2">Cada trazo tiene un propósito</h2>
            <p class="sub">
                El logo de Stokira no es decoración. Es un sistema visual que refleja exactamente lo que
                el software hace: organizar, conectar y hacer crecer tu inventario.
            </p>
        </div>

        {{-- Stage: callouts izquierda · SVG central · callouts derecha --}}
        <div class="ls-stage">

            {{-- Callouts izquierda --}}
            <div class="ls-callouts ls-callouts-l">
                <div class="lsc" data-part="vertical">
                    <div>
                        <div class="lsc-t">Línea Vertical</div>
                        <div class="lsc-d">Estructura, organización y solidez. La base sólida de tu inventario.</div>
                    </div>
                    <div class="lsc-dot" aria-hidden="true"></div>
                </div>
                <div class="lsc" data-part="circle">
                    <div>
                        <div class="lsc-t">Círculo Central</div>
                        <div class="lsc-d">El núcleo del sistema. Todo gira y se conecta desde aquí.</div>
                    </div>
                    <div class="lsc-dot" aria-hidden="true"></div>
                </div>
                <div class="lsc" data-part="diagonal">
                    <div>
                        <div class="lsc-t">Línea Diagonal</div>
                        <div class="lsc-d">Distribución, logística y entrega. Conecta tu stock con tus clientes.</div>
                    </div>
                    <div class="lsc-dot" aria-hidden="true"></div>
                </div>
            </div>

            {{-- SVG del logo animado + barra de progreso --}}
            <div class="ls-center">
                <div class="ls-halo"  aria-hidden="true"></div>
                <div class="ls-ring r1" aria-hidden="true"></div>
                <div class="ls-ring r2" aria-hidden="true"></div>
                <svg id="ls-svg" viewBox="0 0 280 280" xmlns="http://www.w3.org/2000/svg" overflow="visible" aria-label="Logo animado de Stokira">
                    <rect  id="lp-vertical"    class="lp" x="22"  y="14"  width="34"  height="210" rx="17"  fill="#2563eb"/>
                    <rect  id="lp-horizontal"  class="lp" x="56"  y="130" width="100" height="34"  rx="12"  fill="#2563eb" opacity=".5"/>
                    <line  id="lp-diagonal"    class="lp" x1="56" y1="147" x2="224" y2="252" stroke="#1d4ed8" stroke-width="34" stroke-linecap="round"/>
                    <line  id="lp-arrow-body"  class="lp" x1="56" y1="147" x2="228" y2="40"  stroke="#3b82f6" stroke-width="34" stroke-linecap="round"/>
                    <g id="lp-arrow-head" class="lp">
                        <line x1="178" y1="20" x2="236" y2="37" stroke="#93c5fd" stroke-width="13" stroke-linecap="round"/>
                        <line x1="236" y1="37" x2="218" y2="95" stroke="#93c5fd" stroke-width="13" stroke-linecap="round"/>
                    </g>
                    <g id="lp-circle">
                        <circle class="lp" cx="56" cy="147" r="28" fill="#1e3a8a"/>
                        <circle class="lp" cx="56" cy="147" r="17" fill="#3b82f6"/>
                        <circle class="lp" cx="56" cy="147" r="7.5" fill="#bfdbfe"/>
                    </g>
                </svg>
                <div class="ls-bar" aria-hidden="true">
                    <div class="ls-bar-fill" id="ls-progress"></div>
                </div>
            </div>

            {{-- Callouts derecha --}}
            <div class="ls-callouts ls-callouts-r">
                <div class="lsc" data-part="arrow">
                    <div class="lsc-dot" aria-hidden="true"></div>
                    <div>
                        <div class="lsc-t">Flecha Ascendente</div>
                        <div class="lsc-d">Crecimiento, progreso y escalabilidad continua. Tu negocio siempre en movimiento.</div>
                    </div>
                </div>
                <div class="lsc" data-part="horizontal">
                    <div class="lsc-dot" aria-hidden="true"></div>
                    <div>
                        <div class="lsc-t">Línea Horizontal</div>
                        <div class="lsc-d">Los procesos operativos del día a día: entradas, salidas y transferencias de stock.</div>
                    </div>
                </div>
            </div>

        </div>{{-- /ls-stage --}}

        {{-- Lo que comunica Stokira --}}
        <div class="ls-comm reveal">
            <div class="ls-comm-lbl">Lo que comunica Stokira</div>
            <div class="ls-comm-grid">
                <div class="lscc">
                    <div class="lscc-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><path d="M9 12l2 2 4-4m-5-8a8 8 0 100 16A8 8 0 008 2z"/></svg></div>
                    <div class="lscc-t">Control Total</div>
                    <div class="lscc-d">Todo tu inventario centralizado y en tiempo real</div>
                </div>
                <div class="lscc">
                    <div class="lscc-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><path d="M4 4v5h5M16 16v-5h-5"/><path d="M17.5 9A7.5 7.5 0 105 15.5" stroke-linecap="round"/></svg></div>
                    <div class="lscc-t">Flujo Constante</div>
                    <div class="lscc-d">Operaciones rápidas y eficientes sin interrupciones</div>
                </div>
                <div class="lscc">
                    <div class="lscc-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><path d="M4 16V8m4 8V4m4 12v-6m4 6v-3"/></svg></div>
                    <div class="lscc-t">Crecimiento</div>
                    <div class="lscc-d">Escalable a medida que tu empresa crece</div>
                </div>
                <div class="lscc">
                    <div class="lscc-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><circle cx="5" cy="10" r="2"/><circle cx="15" cy="5" r="2"/><circle cx="15" cy="15" r="2"/><path d="M7 9l6-3M7 11l6 3"/></svg></div>
                    <div class="lscc-t">Conectividad</div>
                    <div class="lscc-d">Almacenes, sucursales y proveedores en un solo sistema</div>
                </div>
                <div class="lscc">
                    <div class="lscc-icon"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20" aria-hidden="true"><circle cx="10" cy="10" r="3"/><path d="M10 1v2m0 14v2M1 10h2m14 0h2M4.2 4.2l1.4 1.4m8.8 8.8 1.4 1.4M15.8 4.2l-1.4 1.4M5.6 14.4 4.2 15.8"/></svg></div>
                    <div class="lscc-t">Multimoneda</div>
                    <div class="lscc-d">Costos en dólares, precios en pesos. Perfecto para importadores</div>
                </div>
            </div>
            <div class="ls-tagline">
                <strong>Stokira</strong> — El centro de tu stock.
                <strong>Todo conectado.</strong> Todo bajo control.
            </div>
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════════════
     11. CTA FINAL
     ═══════════════════════════════════════════════════════════════════════ --}}
<section id="cta">
    <div class="cta-glow" aria-hidden="true"></div>
    <div class="cta-inner reveal">
        <h2 class="cta-title">
            ¿Listo para dejar de perder<br><span>stock sin saberlo?</span>
        </h2>
        <p class="cta-sub">
            Contactanos hoy y te configuramos Stokira para tu empresa.
            Sin complejidades, sin demoras. Tu inventario bajo control desde el primer día.
        </p>

        {{-- Form inline: captura email y lo pre-rellena en el modal --}}
        <div class="cta-form">
            <input
                type="email"
                class="cta-inp"
                placeholder="tu@empresa.com"
                id="cta-email"
                aria-label="Correo electrónico"
            />
            <button class="cta-btn" onclick="openModalWithEmail()">Solicitar acceso →</button>
        </div>

        <p class="cta-note">Respondemos en menos de 24 horas hábiles · Sin compromiso</p>

        {{-- Trust badges --}}
        <div class="cta-trust">
            <div class="trust-item"><span class="trust-check" aria-hidden="true">✓</span> 100% web, sin instalación</div>
            <div class="trust-item"><span class="trust-check" aria-hidden="true">✓</span> Configuración incluida</div>
            <div class="trust-item"><span class="trust-check" aria-hidden="true">✓</span> Soporte post-implementación</div>
            <div class="trust-item"><span class="trust-check" aria-hidden="true">✓</span> Sin permanencia mínima</div>
            <a href="https://wa.me/{{ config('stokira.whatsapp_number', '5491112345678') }}?text={{ urlencode('Hola, quiero saber más sobre Stokira') }}"
               target="_blank"
               rel="noopener noreferrer"
               style="color:var(--ok);font-weight:700;background:var(--ok-bg);border:1px solid var(--ok-b);padding:8px 16px;border-radius:20px;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
                💬 Escribinos por WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection
