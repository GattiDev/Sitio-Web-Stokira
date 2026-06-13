{{--
|--------------------------------------------------------------------------
| Partial: Modal de Solicitud de Acceso
|--------------------------------------------------------------------------
| Archivo: resources/views/partials/modal.blade.php
|
| Modal con formulario de contacto para solicitar acceso al sistema.
| Funciona en dos estados:
|   1. #m-form  → formulario visible (nombre, empresa, email, tel, plan, msg)
|   2. #m-ok    → pantalla de confirmación tras enviar
|
| El envío actualmente es mock (JS puro, muestra pantalla de éxito).
| Para enviar datos reales, cambiar submitModal() para hacer un
| fetch() a la ruta POST /solicitud con CSRF token.
|
| Apertura:  openModal()         — desde cualquier CTA de la página
|            openModalWithEmail()— copia el email del campo hero al modal
| Cierre:    closeModal()        — botón X, tecla Escape, o clic en overlay
--}}

<div class="modal-ov" id="modal" onclick="closeModalBg(event)" role="dialog" aria-modal="true" aria-labelledby="modal-title-text">

    <div class="modal-box">

        {{-- ─── Estado 1: Formulario de solicitud ─── --}}
        <div id="m-form">

            {{-- Encabezado del modal con título y botón de cierre --}}
            <div class="modal-top">
                <div>
                    <div class="modal-title" id="modal-title-text">Solicitar Stokira</div>
                    <div class="modal-sub">Completá tus datos y te contactamos en menos de 24 hs.</div>
                </div>
                <button class="modal-close" onclick="closeModal()" aria-label="Cerrar modal">
                    <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12" aria-hidden="true">
                        <path d="M1 1l10 10M11 1L1 11"/>
                    </svg>
                </button>
            </div>

            {{-- Fila: Nombre + Empresa --}}
            <div class="mrow">
                <div class="mfg">
                    <label class="mlbl" for="m-name">Nombre</label>
                    <input type="text" class="minp" placeholder="Juan García" id="m-name" autocomplete="given-name" />
                </div>
                <div class="mfg">
                    <label class="mlbl" for="m-co">Empresa</label>
                    <input type="text" class="minp" placeholder="Mi Empresa S.A." id="m-co" autocomplete="organization" />
                </div>
            </div>

            {{-- Email (requerido) --}}
            <div class="mfg">
                <label class="mlbl" for="m-email">Email *</label>
                <input type="email" class="minp" placeholder="juan@empresa.com" id="m-email" required autocomplete="email" />
            </div>

            {{-- Teléfono --}}
            <div class="mfg">
                <label class="mlbl" for="m-tel">Teléfono</label>
                <input type="tel" class="minp" placeholder="+54 9 11 1234-5678" id="m-tel" autocomplete="tel" />
            </div>

            {{-- Plan de interés --}}
            <div class="mfg">
                <label class="mlbl" for="m-plan">Plan de interés</label>
                <select class="minp" style="appearance:none;cursor:pointer" id="m-plan">
                    <option value="">Seleccioná un plan...</option>
                    <option value="basico">Básico — hasta 3 usuarios</option>
                    <option value="pro">Pro — hasta 10 usuarios</option>
                </select>
            </div>

            {{-- Mensaje libre --}}
            <div class="mfg">
                <label class="mlbl" for="m-msg">¿Alguna pregunta?</label>
                <textarea class="minp" rows="3" placeholder="Contanos sobre tu operación o dudas..." id="m-msg" style="resize:vertical"></textarea>
            </div>

            {{-- Botón de envío --}}
            <button class="mbtn" onclick="submitModal()">Enviar solicitud →</button>

        </div>
        {{-- /m-form --}}

        {{-- ─── Estado 2: Confirmación de envío exitoso ─── --}}
        <div id="m-ok" style="display:none">
            <div class="modal-ok">
                <div class="ok-icon">✅</div>
                <div class="ok-t">¡Solicitud enviada!</div>
                <p class="ok-d">
                    Gracias por tu interés en Stokira.
                    Te contactaremos en menos de 24 horas hábiles para coordinar
                    la configuración del sistema en tu empresa.
                </p>
                <button class="mbtn" style="margin-top:24px" onclick="closeModal()">Cerrar</button>
            </div>
        </div>
        {{-- /m-ok --}}

    </div>
    {{-- /modal-box --}}

</div>
{{-- /modal-ov --}}
