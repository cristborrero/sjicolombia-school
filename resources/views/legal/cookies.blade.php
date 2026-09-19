@extends('layouts.app')

@section('title', $title . ' · SJI Escuela Jurídica')
@section('meta_description', $meta_description)

@section('content')

{{-- ═══════════════════════════════════════════════
     HERO HEADER
═══════════════════════════════════════════════ --}}
<section class="bg-navy pt-24 pb-16">
    <div class="max-w-editorial mx-auto px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-block text-[11px] font-bold text-gold/80 uppercase tracking-[0.18em] mb-5 gold-line">
                Legal &amp; Transparencia
            </span>
            <h1 class="font-display text-4xl lg:text-5xl text-white font-bold leading-tight mb-4">
                Política de Cookies
            </h1>
            <p class="text-gray-400 text-base leading-relaxed max-w-2xl">
                Información sobre las tecnologías de rastreo que utilizamos en la plataforma SJI Escuela Jurídica y cómo puede administrarlas.
            </p>
            <div class="mt-6 flex flex-wrap gap-4 text-xs text-gray-500">
                <span>Vigente desde: <strong class="text-gold/70">{{ $effective_date }}</strong></span>
                <span class="text-white/20">|</span>
                <span>Última actualización: <strong class="text-gold/70">{{ $updated_date }}</strong></span>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════
     CONTENT + LATERAL NAV
═══════════════════════════════════════════════ --}}
<section class="bg-ivory py-20">
    <div class="max-w-editorial mx-auto px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-14">

            {{-- ── Lateral nav ── --}}
            <aside class="lg:w-60 shrink-0">
                <div class="sticky top-28">
                    <p class="text-[10px] font-bold text-ink/40 uppercase tracking-[0.18em] mb-4">Marco Legal</p>
                    <nav class="space-y-1 text-sm">
                        <a href="{{ route('legal.privacy') }}" class="flex items-center gap-2 px-3 py-2 rounded-md text-gray-500 hover:text-ink hover:bg-navy/5 transition-colors duration-150">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Privacidad y Datos
                        </a>
                        <a href="{{ route('legal.terms') }}" class="flex items-center gap-2 px-3 py-2 rounded-md text-gray-500 hover:text-ink hover:bg-navy/5 transition-colors duration-150">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Términos y Condiciones
                        </a>
                        <a href="{{ route('legal.cookies') }}" class="flex items-center gap-2 px-3 py-2 rounded-md font-semibold text-gold bg-navy/5 border border-gold/20">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Política de Cookies
                        </a>
                    </nav>

                    <div class="mt-10 p-4 bg-navy/5 border border-navy/10 rounded-lg">
                        <p class="text-[11px] font-semibold text-ink/60 uppercase tracking-wider mb-2">Gestionar Consentimiento</p>
                        <p class="text-xs text-gray-500 leading-relaxed mb-3">
                            Puede cambiar sus preferencias de cookies en cualquier momento borrando los datos del sitio en su navegador.
                        </p>
                        <button
                            onclick="localStorage.removeItem('sji_cookie_consent'); location.reload();"
                            class="text-xs text-gold hover:text-gold/70 font-semibold transition-colors duration-150">
                            Restablecer preferencias →
                        </button>
                    </div>
                </div>
            </aside>

            {{-- ── Main content ── --}}
            <div class="flex-1 max-w-3xl">
                <div class="prose-legal">

                    {{-- 1. Qué son las cookies --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">1. ¿Qué son las Cookies?</h2>
                        <p class="legal-body">
                            Las cookies son pequeños archivos de texto que los sitios web almacenan en su dispositivo (computador, tableta o teléfono) cuando usted los visita. Permiten que la plataforma recuerde información sobre su visita, como su idioma preferido y otras configuraciones, lo que puede facilitar su próxima visita y hacer que el sitio le resulte más útil.
                        </p>
                    </div>

                    {{-- 2. Qué cookies usamos --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">2. Cookies que Utilizamos</h2>
                        <p class="legal-body">En SJI Escuela Jurídica utilizamos únicamente las cookies estrictamente necesarias para el funcionamiento correcto de la plataforma.</p>

                        <h3 class="text-base font-bold text-ink mt-6 mb-3">2.1 Cookies Esenciales (siempre activas)</h3>
                        <p class="legal-body">Son indispensables para que la plataforma funcione correctamente. Sin ellas no es posible navegar de forma segura ni acceder a los cursos.</p>
                        <div class="legal-table-wrapper">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Tipo</th>
                                        <th>Finalidad</th>
                                        <th>Duración</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded font-mono">laravel_session</code></td>
                                        <td>Sesión</td>
                                        <td>Mantiene la sesión de usuario autenticado durante la navegación.</td>
                                        <td>Sesión del navegador</td>
                                    </tr>
                                    <tr>
                                        <td><code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded font-mono">XSRF-TOKEN</code></td>
                                        <td>Seguridad</td>
                                        <td>Protege los formularios contra ataques de falsificación de solicitudes (CSRF).</td>
                                        <td>2 horas</td>
                                    </tr>
                                    <tr>
                                        <td><code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded font-mono">sji_cookie_consent</code></td>
                                        <td>Preferencia</td>
                                        <td>Almacena su elección sobre el consentimiento de cookies (localStorage).</td>
                                        <td>Permanente (hasta que se borre)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3 class="text-base font-bold text-ink mt-8 mb-3">2.2 Cookies de Rendimiento y Análisis</h3>
                        <p class="legal-body">
                            Actualmente SJI Escuela Jurídica <strong>no utiliza herramientas de análisis de terceros</strong> (Google Analytics, Meta Pixel, etc.). Cualquier incorporación futura de este tipo de cookies se anunciará en una versión actualizada de esta política y requerirá su consentimiento previo.
                        </p>

                        <h3 class="text-base font-bold text-ink mt-8 mb-3">2.3 Cookies de Publicidad</h3>
                        <p class="legal-body">
                            SJI Colombia <strong>no utiliza</strong> cookies de publicidad comportamental ni de rastreo entre sitios web en esta plataforma.
                        </p>
                    </div>

                    {{-- 3. Cómo controlarlas --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">3. Cómo Controlar y Eliminar Cookies</h2>
                        <p class="legal-body">
                            Puede configurar su navegador para rechazar todas las cookies, aceptar solo ciertas cookies o recibir una notificación cuando un sitio web intente instalar una cookie. Le informamos que la desactivación de cookies esenciales puede impedir el acceso a áreas protegidas de la plataforma (p. ej., sus cursos).
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                            <a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-3 p-4 bg-white border border-gray-200 rounded-lg hover:border-gold/40 transition-colors duration-150 group">
                                <div class="w-8 h-8 rounded-full bg-[#4285F4] flex items-center justify-center shrink-0">
                                    <span class="text-white text-xs font-bold">C</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-ink group-hover:text-gold transition-colors">Google Chrome</p>
                                    <p class="text-xs text-gray-500">Configuración de cookies →</p>
                                </div>
                            </a>
                            <a href="https://support.mozilla.org/es/kb/habilitar-y-deshabilitar-cookies-sitios-web-rastrear-preferencias" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-3 p-4 bg-white border border-gray-200 rounded-lg hover:border-gold/40 transition-colors duration-150 group">
                                <div class="w-8 h-8 rounded-full bg-[#FF7139] flex items-center justify-center shrink-0">
                                    <span class="text-white text-xs font-bold">F</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-ink group-hover:text-gold transition-colors">Mozilla Firefox</p>
                                    <p class="text-xs text-gray-500">Configuración de cookies →</p>
                                </div>
                            </a>
                            <a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-3 p-4 bg-white border border-gray-200 rounded-lg hover:border-gold/40 transition-colors duration-150 group">
                                <div class="w-8 h-8 rounded-full bg-[#0070C9] flex items-center justify-center shrink-0">
                                    <span class="text-white text-xs font-bold">S</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-ink group-hover:text-gold transition-colors">Apple Safari</p>
                                    <p class="text-xs text-gray-500">Configuración de cookies →</p>
                                </div>
                            </a>
                            <a href="https://support.microsoft.com/es-es/microsoft-edge/ver-y-eliminar-el-historial-del-explorador-en-microsoft-edge-00cf7943-a9e1-975a-a33d-ac10ce454ca4" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-3 p-4 bg-white border border-gray-200 rounded-lg hover:border-gold/40 transition-colors duration-150 group">
                                <div class="w-8 h-8 rounded-full bg-[#0078D4] flex items-center justify-center shrink-0">
                                    <span class="text-white text-xs font-bold">E</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-ink group-hover:text-gold transition-colors">Microsoft Edge</p>
                                    <p class="text-xs text-gray-500">Configuración de cookies →</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- 4. Consentimiento --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">4. Consentimiento</h2>
                        <p class="legal-body">
                            Al continuar navegando en SJI Escuela Jurídica tras recibir el aviso de cookies, usted presta su consentimiento para el uso de las cookies esenciales descritas en esta política. Puede revocar o modificar este consentimiento en cualquier momento a través de la configuración de su navegador o usando el botón <strong>«Restablecer preferencias»</strong> disponible en el panel lateral de esta página.
                        </p>
                    </div>

                    {{-- 5. Actualizaciones --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">5. Actualizaciones a esta Política</h2>
                        <p class="legal-body">
                            SJI Colombia se reserva el derecho de actualizar esta Política de Cookies para reflejar cambios en las tecnologías utilizadas o en la legislación aplicable. Cualquier modificación relevante será comunicada mediante aviso en la plataforma antes de su entrada en vigencia.
                        </p>
                    </div>

                    {{-- 6. Contacto --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">6. Contacto</h2>
                        <p class="legal-body">
                            Para consultas relacionadas con esta Política de Cookies, puede contactarnos por WhatsApp al <strong>+57 300 123 4567</strong> en horario de atención: lunes a viernes, 8:00 a.m. – 5:00 p.m.
                        </p>
                    </div>

                </div>{{-- .prose-legal --}}
            </div>{{-- .flex-1 --}}
        </div>{{-- .flex --}}
    </div>
</section>

@push('styles')
<style>
.gold-line { position: relative; }
.gold-line::before {
    content: '';
    display: inline-block;
    width: 24px;
    height: 2px;
    background: #B99A5B;
    margin-right: 10px;
    vertical-align: middle;
    margin-bottom: 2px;
}
.legal-heading {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 1.375rem;
    font-weight: 700;
    color: #0B1726;
    margin-bottom: 0.75rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e8e5dd;
}
.legal-body {
    font-size: 0.9375rem;
    color: #4b5563;
    line-height: 1.75;
    margin-bottom: 1rem;
}
.legal-table-wrapper { overflow-x: auto; margin: 1rem 0; }
.legal-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
.legal-table th {
    background: #0B1726;
    color: #B99A5B;
    font-weight: 600;
    text-align: left;
    padding: 0.625rem 0.875rem;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
.legal-table td {
    padding: 0.625rem 0.875rem;
    color: #4b5563;
    border-bottom: 1px solid #f3f0e8;
    vertical-align: top;
    line-height: 1.5;
}
.legal-table tr:last-child td { border-bottom: none; }
.legal-table tr:hover td { background: #faf9f5; }
</style>
@endpush

@endsection
