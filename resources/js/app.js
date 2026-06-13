/**
 * ==========================================================================
 * Stokira Landing — JavaScript Principal
 * ==========================================================================
 * Archivo: resources/js/app.js
 *
 * Contiene toda la interactividad del sitio, organizada en módulos
 * con comentarios explicativos. Se compila con Laravel Vite.
 *
 * ÍNDICE:
 *   1. Reveal on scroll (IntersectionObserver)
 *   2. Nav shadow al hacer scroll
 *   3. Smooth scroll para links de ancla
 *   4. Menú mobile (hamburguesa)
 *   5. Contadores animados
 *   6. FAQ accordion
 *   7. Modal de solicitud
 *   8. Logo Story — interactividad de partes del logo
 * ==========================================================================
 */


/* ─────────────────────────────────────────────────────────────────────────
   1. REVEAL ON SCROLL
   Elementos con clase .reveal aparecen con animación al entrar al viewport.
   Una vez visibles, se dejan de observar para no repetir la animación.
   ───────────────────────────────────────────────────────────────────────── */
const revealElements = document.querySelectorAll('.reveal');

const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('v');       // dispara la transición CSS
                revealObserver.unobserve(entry.target); // no repetir
            }
        });
    },
    {
        threshold: 0.08,
        rootMargin: '0px 0px -28px 0px' // activa un poco antes del borde inferior
    }
);

revealElements.forEach(el => revealObserver.observe(el));


/* ─────────────────────────────────────────────────────────────────────────
   2. NAV SHADOW AL SCROLL
   Agrega clase .scrolled al navbar cuando el usuario scrollea hacia abajo.
   El CSS aplica una sombra para dar profundidad.
   ───────────────────────────────────────────────────────────────────────── */
window.addEventListener('scroll', () => {
    const navbar = document.getElementById('navbar');
    if (navbar) {
        navbar.classList.toggle('scrolled', window.scrollY > 10);
    }
});


/* ─────────────────────────────────────────────────────────────────────────
   3. SMOOTH SCROLL
   Intercepta todos los links de ancla (#seccion) y usa scrollIntoView
   para un scroll suave nativo (también funciona con scroll-behavior:smooth
   en CSS, pero esto garantiza compatibilidad y permite mayor control).
   ───────────────────────────────────────────────────────────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
        const targetSelector = anchor.getAttribute('href');
        const target = document.querySelector(targetSelector);
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});


/* ─────────────────────────────────────────────────────────────────────────
   4. MENÚ MOBILE
   Abre/cierra el panel mobile-nav añadiendo/removiendo la clase .open.
   ───────────────────────────────────────────────────────────────────────── */

/**
 * Alterna la visibilidad del menú mobile.
 * Llamado desde el botón hamburguesa en el navbar.
 */
function toggleMN() {
    const mobileNav = document.getElementById('mnav');
    if (mobileNav) mobileNav.classList.toggle('open');
}

/**
 * Cierra el menú mobile.
 * Llamado desde cada link del menú al hacer clic.
 */
function closeMN() {
    const mobileNav = document.getElementById('mnav');
    if (mobileNav) mobileNav.classList.remove('open');
}

// Exponer al scope global para los onclick en el HTML
window.toggleMN = toggleMN;
window.closeMN  = closeMN;


/* ─────────────────────────────────────────────────────────────────────────
   5. CONTADORES ANIMADOS
   Elementos con clase .counter y data-target="N" animan de 0 a N
   usando easing cúbico (ease-out) cuando entran al viewport.
   ───────────────────────────────────────────────────────────────────────── */

/**
 * Anima un elemento contador desde 0 hasta data-target.
 * @param {HTMLElement} el — El elemento con clase .counter
 */
function animCounter(el) {
    const target   = parseInt(el.dataset.target, 10);
    const start    = performance.now();
    const duration = 1800; // ms

    function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        // Easing: ease-out cúbico → desacelera al final
        const eased    = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(eased * target);

        if (progress < 1) {
            requestAnimationFrame(tick);
        } else {
            el.textContent = target; // asegurar valor final exacto
        }
    }

    requestAnimationFrame(tick);
}

// Observar los contadores: se activan al entrar al viewport
const counterObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.5 }
);

document.querySelectorAll('.counter').forEach(el => counterObserver.observe(el));


/* ─────────────────────────────────────────────────────────────────────────
   6. FAQ ACCORDION
   Abre/cierra preguntas frecuentes. Solo una puede estar abierta a la vez.
   ───────────────────────────────────────────────────────────────────────── */

/**
 * Alterna el estado de un ítem del FAQ.
 * Si el ítem clicado ya está abierto, lo cierra.
 * Si está cerrado, cierra todos los demás y lo abre.
 * @param {HTMLElement} item — El elemento .faq-item clicado
 */
function toggleFaq(item) {
    const isOpen = item.classList.contains('open');

    // Cerrar todos los ítems abiertos
    document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));

    // Si no estaba abierto, abrirlo
    if (!isOpen) item.classList.add('open');
}

window.toggleFaq = toggleFaq;


/* ─────────────────────────────────────────────────────────────────────────
   7. MODAL DE SOLICITUD
   Maneja apertura, cierre, pre-relleno de email y estado de éxito.

   TODO para producción: reemplazar submitModal() con un fetch() real
   a la ruta POST /solicitud que envíe los datos por email.
   ───────────────────────────────────────────────────────────────────────── */

/**
 * Abre el modal de solicitud.
 */
function openModal() {
    const modal = document.getElementById('modal');
    if (modal) {
        modal.classList.add('open');
        document.body.style.overflow = 'hidden'; // evitar scroll del fondo
    }
}

/**
 * Abre el modal y pre-rellena el campo email con el valor del CTA hero.
 * Si el campo email del CTA tiene valor, lo copia al input del modal.
 */
function openModalWithEmail() {
    const ctaEmail   = document.getElementById('cta-email');
    const modalEmail = document.getElementById('m-email');
    if (ctaEmail && modalEmail && ctaEmail.value) {
        modalEmail.value = ctaEmail.value;
    }
    openModal();
}

/**
 * Cierra el modal y resetea el formulario al estado inicial
 * (con un pequeño delay para que la animación de cierre termine).
 */
function closeModal() {
    const modal = document.getElementById('modal');
    if (modal) {
        modal.classList.remove('open');
        document.body.style.overflow = '';

        // Resetear estados con delay para no "flashear" el cambio
        setTimeout(() => {
            const form    = document.getElementById('m-form');
            const success = document.getElementById('m-ok');
            if (form)    form.style.display    = 'block';
            if (success) success.style.display = 'none';
        }, 300);
    }
}

/**
 * Cierra el modal si se clickea el overlay (fondo oscuro).
 * No cierra si se clickea dentro del .modal-box.
 * @param {MouseEvent} e
 */
function closeModalBg(e) {
    if (e.target === document.getElementById('modal')) {
        closeModal();
    }
}

/**
 * Envía el formulario al servidor via fetch() y muestra el estado de éxito.
 * Hace POST a /solicitud con los datos del modal.
 * Laravel los recibe en LandingController@solicitud y envía el email.
 */
async function submitModal() {
    const emailInput = document.getElementById('m-email');

    // Validación básica: el email es obligatorio
    if (!emailInput || !emailInput.value.trim()) {
        emailInput && emailInput.focus();
        return;
    }

    // Referencia al botón para deshabilitar mientras envía
    const btn = document.querySelector('#m-form .mbtn');
    if (btn) {
        btn.disabled    = true;
        btn.textContent = 'Enviando...';
    }

    try {
        // Enviar los datos al servidor
        const response = await fetch('/solicitud', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                // Token CSRF de Laravel — está en el <meta> del layout
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                name:    document.getElementById('m-name')?.value    || '',
                company: document.getElementById('m-co')?.value      || '',
                email:   emailInput.value,
                phone:   document.getElementById('m-tel')?.value     || '',
                plan:    document.getElementById('m-plan')?.value    || '',
                message: document.getElementById('m-msg')?.value     || '',
            }),
        });

        const data = await response.json();

        if (data.success) {
            // Éxito: mostrar pantalla de confirmación
            const form    = document.getElementById('m-form');
            const success = document.getElementById('m-ok');
            if (form)    form.style.display    = 'none';
            if (success) success.style.display = 'block';
        } else {
            // Error del servidor: mostrar mensaje
            alert(data.message || 'Hubo un problema al enviar. Intentá de nuevo.');
        }

    } catch (err) {
        // Error de red o inesperado
        alert('No se pudo enviar la solicitud. Escribinos directamente a gattidev323@gmail.com');
        console.error('Error submitModal:', err);

    } finally {
        // Siempre rehabilitar el botón
        if (btn) {
            btn.disabled    = false;
            btn.textContent = 'Enviar solicitud →';
        }
    }
}

// Cerrar modal con tecla Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
});

// Exponer funciones al scope global (usadas desde onclick en Blade)
window.openModal          = openModal;
window.openModalWithEmail = openModalWithEmail;
window.closeModal         = closeModal;
window.closeModalBg       = closeModalBg;
window.submitModal        = submitModal;


/* ─────────────────────────────────────────────────────────────────────────
   8. LOGO STORY — Interactividad
   Ciclo automático que resalta cada parte del logo SVG con glow y
   atenúa las demás. Los callouts laterales responden al hover/clic.
   ───────────────────────────────────────────────────────────────────────── */
(function initLogoStory() {

    // Partes del logo en orden del ciclo automático
    const PARTS    = ['vertical', 'circle', 'horizontal', 'diagonal', 'arrow'];
    const INTERVAL = 2600; // ms entre cada parte
    const TICK     = 50;   // ms de actualización de la barra de progreso

    const svg = document.getElementById('ls-svg');
    if (!svg) return; // Si no existe la sección, no ejecutar

    const allCallouts    = document.querySelectorAll('.lsc');
    const progressFill   = document.getElementById('ls-progress');

    /**
     * Mapa de partes → IDs de elementos SVG a resaltar.
     * La flecha tiene dos elementos (cuerpo + punta).
     */
    const partMap = {
        vertical:   ['lp-vertical'],
        circle:     ['lp-circle'],
        horizontal: ['lp-horizontal'],
        diagonal:   ['lp-diagonal'],
        arrow:      ['lp-arrow-body', 'lp-arrow-head'],
    };

    const allParts = svg.querySelectorAll('.lp');

    let currentPart  = null;
    let autoTimer    = null;
    let progressTimer = null;
    let progressMs   = 0;
    let paused       = false;
    let cycleIdx     = 0;

    /**
     * Activa visualmente una parte del logo:
     * - Agrega .has-active al SVG (atenúa todas las partes)
     * - Agrega .lp-on a los elementos de la parte activa (los resalta)
     * - Marca el callout correspondiente con clase .on
     * @param {string} name — Nombre de la parte (key de partMap)
     */
    function activatePart(name) {
        currentPart = name;
        svg.classList.add('has-active');

        // Quitar estado activo de todas las partes y callouts
        allParts.forEach(el => el.classList.remove('lp-on'));
        allCallouts.forEach(c => c.classList.remove('on'));

        // Activar los elementos SVG correspondientes
        (partMap[name] || []).forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            // Si es un <g>, activar también sus hijos con clase .lp
            if (el.tagName === 'g') {
                el.querySelectorAll('.lp').forEach(ch => ch.classList.add('lp-on'));
            }
            el.classList.add('lp-on');
        });

        // Activar el callout correspondiente
        allCallouts.forEach(c => {
            if (c.dataset.part === name) c.classList.add('on');
        });
    }

    /**
     * Resetea la barra de progreso a 0.
     */
    function resetProgress() {
        progressMs = 0;
        if (progressFill) progressFill.style.width = '0%';
    }

    /**
     * Inicia el timer de progreso visual (barra azul bajo el logo).
     * Se actualiza cada TICK ms.
     */
    function startProgress() {
        clearInterval(progressTimer);
        resetProgress();
        progressTimer = setInterval(() => {
            if (paused) return; // pausar si el usuario está haciendo hover
            progressMs += TICK;
            const pct = Math.min((progressMs / INTERVAL) * 100, 100);
            if (progressFill) progressFill.style.width = pct + '%';
        }, TICK);
    }

    /**
     * Inicia el ciclo automático: avanza por cada parte cada INTERVAL ms.
     */
    function startCycle() {
        clearInterval(autoTimer);
        cycleIdx = 0;
        activatePart(PARTS[cycleIdx]);
        startProgress();

        autoTimer = setInterval(() => {
            if (paused) return;
            cycleIdx = (cycleIdx + 1) % PARTS.length;
            activatePart(PARTS[cycleIdx]);
            startProgress();
        }, INTERVAL);
    }

    // ── Event listeners en los callouts ─────────────────────────────────

    allCallouts.forEach(callout => {

        // Hover: pausar ciclo y activar la parte correspondiente
        callout.addEventListener('mouseenter', () => {
            paused = true;
            // Desactivar transición de la barra para que no "salte"
            if (progressFill) progressFill.style.transition = 'none';
            activatePart(callout.dataset.part);
        });

        // Mouse leave: reanudar ciclo desde la parte que estaba activa
        callout.addEventListener('mouseleave', () => {
            paused   = false;
            cycleIdx = PARTS.indexOf(callout.dataset.part);
            if (cycleIdx < 0) cycleIdx = 0;
            if (progressFill) progressFill.style.transition = '';
            startProgress();
        });

        // Clic: activar la parte y reanudar ciclo desde ahí
        callout.addEventListener('click', () => {
            paused   = false;
            cycleIdx = PARTS.indexOf(callout.dataset.part);
            activatePart(callout.dataset.part);
            startProgress();
        });

    });

    // Iniciar el ciclo con un pequeño delay para que el usuario cargue la página
    setTimeout(() => {
        if (svg) startCycle();
    }, 800);

})();
