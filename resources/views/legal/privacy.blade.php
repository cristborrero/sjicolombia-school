@extends('layouts.app')

@section('title', $title . ' · SJI Escuela Jurídica')
@section('meta_description', $meta_description)

@section('content')

{{-- ═══════════════════════════════════════════════
     HERO HEADER — Legal page banner
═══════════════════════════════════════════════ --}}
<section class="bg-navy pt-24 pb-16">
    <div class="max-w-editorial mx-auto px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-block text-[11px] font-bold text-gold/80 uppercase tracking-[0.18em] mb-5 gold-line">
                Legal &amp; Transparencia
            </span>
            <h1 class="font-display text-4xl lg:text-5xl text-white font-bold leading-tight mb-4">
                Política de Tratamiento<br>de Datos Personales
            </h1>
            <p class="text-gray-400 text-base leading-relaxed max-w-2xl">
                Conforme a la Ley Estatutaria 1581 de 2012 y el Decreto 1377 de 2013, SJI Colombia informa el tratamiento responsable que da a sus datos personales.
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
                        <a href="{{ route('legal.privacy') }}" class="flex items-center gap-2 px-3 py-2 rounded-md font-semibold text-gold bg-navy/5 border border-gold/20">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Privacidad y Datos
                        </a>
                        <a href="{{ route('legal.terms') }}" class="flex items-center gap-2 px-3 py-2 rounded-md text-gray-500 hover:text-ink hover:bg-navy/5 transition-colors duration-150">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Términos y Condiciones
                        </a>
                        <a href="{{ route('legal.cookies') }}" class="flex items-center gap-2 px-3 py-2 rounded-md text-gray-500 hover:text-ink hover:bg-navy/5 transition-colors duration-150">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Política de Cookies
                        </a>
                    </nav>

                    <div class="mt-10 p-4 bg-navy/5 border border-navy/10 rounded-lg">
                        <p class="text-[11px] font-semibold text-ink/60 uppercase tracking-wider mb-2">Solicitudes PQRS</p>
                        <p class="text-xs text-gray-500 leading-relaxed mb-3">
                            Para ejercer sus derechos de Habeas Data, escríbanos directamente.
                        </p>
                        <a href="https://wa.me/573001234567?text=Solicitud%20de%20datos%20personales"
                           target="_blank"
                           class="text-xs text-gold hover:text-gold/70 font-semibold transition-colors duration-150">
                            Contactar por WhatsApp →
                        </a>
                    </div>
                </div>
            </aside>

            {{-- ── Main content ── --}}
            <div class="flex-1 max-w-3xl">
                <div class="prose-legal">

                    {{-- 1. Responsable del tratamiento --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">1. Responsable del Tratamiento</h2>
                        <div class="legal-callout">
                            <p class="text-sm leading-relaxed text-gray-700 mb-0">
                                <strong class="text-ink">Soluciones Jurídicas e Inmobiliarias de Colombia S.A.S.</strong><br>
                                (SJI Colombia — SJI Escuela Jurídica)<br>
                                Ciudad: Santa Marta, Magdalena, Colombia<br>
                                Canal de contacto: WhatsApp +57 300 123 4567 / correo institucional<br>
                                Horario de atención: Lunes a viernes, 8:00 a.m. – 5:00 p.m.
                            </p>
                        </div>
                    </div>

                    {{-- 2. Marco legal --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">2. Marco Legal Aplicable</h2>
                        <p class="legal-body">
                            El tratamiento de datos personales en la plataforma SJI Escuela Jurídica se rige por:
                        </p>
                        <ul class="legal-list">
                            <li><strong>Ley Estatutaria 1581 de 2012</strong> — Protección de Datos Personales (Habeas Data).</li>
                            <li><strong>Decreto Reglamentario 1377 de 2013</strong> — Reglamentación parcial de la Ley 1581 de 2012.</li>
                            <li><strong>Decreto Único Reglamentario 1074 de 2015</strong> — Regulación del sector comercio.</li>
                            <li>Circulares y guías de la <strong>Superintendencia de Industria y Comercio (SIC)</strong>.</li>
                        </ul>
                    </div>

                    {{-- 3. Datos recolectados --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">3. Datos Personales Recolectados</h2>
                        <p class="legal-body">De acuerdo con el propósito del servicio, recopilamos las siguientes categorías de datos:</p>

                        <div class="legal-table-wrapper">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Categoría</th>
                                        <th>Datos específicos</th>
                                        <th>Canal de recolección</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Identificación</td>
                                        <td>Nombre completo, tipo y número de documento de identidad</td>
                                        <td>Registro de usuario, matrícula</td>
                                    </tr>
                                    <tr>
                                        <td>Contacto</td>
                                        <td>Correo electrónico, número de teléfono/WhatsApp</td>
                                        <td>Formularios de registro</td>
                                    </tr>
                                    <tr>
                                        <td>Académicos</td>
                                        <td>Cursos matriculados, sesiones completadas, calificaciones</td>
                                        <td>Plataforma LMS</td>
                                    </tr>
                                    <tr>
                                        <td>Certificación</td>
                                        <td>Código único QR de certificado (sin número de cédula expuesto públicamente)</td>
                                        <td>Emisión de certificado digital</td>
                                    </tr>
                                    <tr>
                                        <td>Pago</td>
                                        <td>Referencia de transacción Bold (No almacenamos datos de tarjeta)</td>
                                        <td>Pasarela Bold.co</td>
                                    </tr>
                                    <tr>
                                        <td>Navegación</td>
                                        <td>Cookies de sesión técnica (laravel_session, XSRF-TOKEN)</td>
                                        <td>Plataforma web automáticamente</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-xs text-gray-500 mt-3 italic">
                            SJI Colombia no recolecta datos sensibles (salud, religión, orientación sexual, filiación política) ni datos de menores de 18 años.
                        </p>
                    </div>

                    {{-- 4. Finalidades --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">4. Finalidades del Tratamiento</h2>
                        <p class="legal-body">Sus datos personales se utilizan exclusivamente para:</p>
                        <ul class="legal-list">
                            <li>Gestionar su registro, autenticación y acceso a la plataforma educativa.</li>
                            <li>Procesar la matrícula en cursos de formación continua y liquidar el pago correspondiente mediante Bold.</li>
                            <li>Emitir, gestionar y verificar certificados digitales con código QR de autenticidad.</li>
                            <li>Enviar comunicaciones académicas relacionadas con los cursos inscritos (avances, nuevas sesiones, material de apoyo).</li>
                            <li>Gestionar el historial académico del estudiante dentro de la plataforma.</li>
                            <li>Atender solicitudes PQRS (Peticiones, Quejas, Reclamos y Sugerencias).</li>
                            <li>Cumplir obligaciones legales y contables ante las autoridades colombianas competentes.</li>
                            <li>Informar sobre nuevos cursos, programas y contenidos académicos vinculados al derecho inmobiliario y propiedad horizontal (con posibilidad de cancelar la suscripción en cualquier momento).</li>
                        </ul>
                        <div class="legal-notice mt-4">
                            <p class="text-sm text-gray-700">
                                <strong>Importante:</strong> SJI Colombia <strong>no</strong> vende, cede a título oneroso ni comercializa los datos personales de sus usuarios a terceros no vinculados directamente con la prestación del servicio.
                            </p>
                        </div>
                    </div>

                    {{-- 5. Derechos de los titulares --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">5. Derechos de los Titulares (Habeas Data)</h2>
                        <p class="legal-body">
                            En virtud de la Ley 1581 de 2012 (art. 8), usted como titular tiene los siguientes derechos:
                        </p>
                        <ul class="legal-list">
                            <li><strong>Conocer</strong> los datos personales que tenemos sobre usted.</li>
                            <li><strong>Actualizar y rectificar</strong> la información inexacta, incompleta o fraccionada.</li>
                            <li><strong>Suprimir</strong> sus datos cuando no sean necesarios para la finalidad que motivó su recolección o cuando haya vencido el término autorizado.</li>
                            <li><strong>Revocar</strong> la autorización de tratamiento de datos, en la medida en que no exista impedimento legal o contractual.</li>
                            <li><strong>Acceder</strong> gratuitamente a sus datos personales que hayan sido objeto de tratamiento.</li>
                            <li><strong>Presentar quejas</strong> ante la Superintendencia de Industria y Comercio (SIC) cuando considere que existe una vulneración a la normativa de protección de datos.</li>
                        </ul>
                    </div>

                    {{-- 6. Procedimiento PQRS --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">6. Procedimiento para Consultas y Reclamos (PQRS)</h2>
                        <p class="legal-body">
                            Para ejercer cualquiera de sus derechos, comuníquese con nosotros por los siguientes canales:
                        </p>
                        <div class="legal-callout">
                            <p class="text-sm text-gray-700 leading-relaxed">
                                <strong>Canal 1 — WhatsApp:</strong> +57 300 123 4567<br>
                                <strong>Canal 2 — Correo electrónico:</strong> protecciondatos@sjiescuela.co<br>
                                <strong>Horario de atención:</strong> Lunes a viernes, 8:00 a.m. – 5:00 p.m.
                            </p>
                        </div>
                        <div class="legal-table-wrapper mt-6">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Tipo de solicitud</th>
                                        <th>Trámite interno</th>
                                        <th>Término de respuesta</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Consulta de datos</td>
                                        <td>Verificación de identidad + revisión de base de datos</td>
                                        <td><strong>10 días hábiles</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Reclamo / Corrección / Supresión / Revocación</td>
                                        <td>Radicación, estudio y decisión motivada</td>
                                        <td><strong>15 días hábiles</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-xs text-gray-500 mt-3">
                            Si la solicitud no puede resolverse en el término indicado, SJI Colombia le informará los motivos de la demora y la fecha estimada de respuesta, conforme al artículo 14 de la Ley 1581 de 2012.
                        </p>
                    </div>

                    {{-- 7. Transferencias internacionales --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">7. Transferencia y Transmisión de Datos</h2>
                        <p class="legal-body">
                            SJI Colombia podrá compartir datos con proveedores tecnológicos de confianza bajo estrictas cláusulas de confidencialidad y tratamiento, entre ellos:
                        </p>
                        <ul class="legal-list">
                            <li><strong>Bold.co</strong> — Procesador de pagos electrónicos (para la liquidación y antifraude de transacciones).</li>
                            <li><strong>Proveedores de infraestructura cloud</strong> — Servidores de alojamiento seguros ubicados en Colombia o en jurisdicciones con nivel adecuado de protección.</li>
                        </ul>
                        <p class="legal-body">
                            Ninguna transferencia a terceros internacionales se realizará sin la debida autorización del titular o sin las garantías exigidas por el artículo 26 de la Ley 1581 de 2012.
                        </p>
                    </div>

                    {{-- 8. Vigencia --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">8. Vigencia de la Política y Autorización</h2>
                        <p class="legal-body">
                            Esta política rige a partir del <strong>{{ $effective_date }}</strong>. Los datos personales serán conservados durante el tiempo necesario para cumplir las finalidades descritas y las obligaciones legales colombianas aplicables. Cualquier cambio material en esta política será notificado a los titulares con al menos <strong>10 días hábiles de anticipación</strong> a través de los canales registrados.
                        </p>
                    </div>

                    {{-- 9. Autoridad de control --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">9. Autoridad de Control</h2>
                        <p class="legal-body">
                            La entidad responsable de supervisar el cumplimiento de la normativa de protección de datos en Colombia es la
                            <strong>Superintendencia de Industria y Comercio (SIC)</strong>,
                            <a href="https://www.sic.gov.co" target="_blank" rel="noopener noreferrer" class="text-gold hover:text-gold/70 font-semibold transition-colors">www.sic.gov.co</a>.
                            Usted puede radicar una queja ante la SIC si considera que sus derechos han sido vulnerados.
                        </p>
                    </div>

                </div>{{-- .prose-legal --}}
            </div>{{-- .flex-1 --}}
        </div>{{-- .flex --}}
    </div>
</section>

@push('styles')
<style>
/* ─── Legal Page Styles ─── */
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
.legal-list {
    list-style: none;
    padding: 0;
    margin: 0 0 1rem;
    space-y: 0.5rem;
}
.legal-list li {
    font-size: 0.9375rem;
    color: #4b5563;
    line-height: 1.7;
    padding: 0.35rem 0 0.35rem 1.25rem;
    position: relative;
    border-bottom: 1px solid #f3f0e8;
}
.legal-list li::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0.85rem;
    width: 6px;
    height: 6px;
    background: #B99A5B;
    border-radius: 50%;
}
.legal-callout {
    background: #0B1726;
    border-left: 3px solid #B99A5B;
    border-radius: 0 6px 6px 0;
    padding: 1rem 1.25rem;
    margin-bottom: 1rem;
}
.legal-callout p { color: #d1d5db; margin: 0; }
.legal-callout strong { color: #fff; }
.legal-notice {
    background: #fef9f0;
    border: 1px solid #B99A5B33;
    border-radius: 6px;
    padding: 0.875rem 1rem;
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
