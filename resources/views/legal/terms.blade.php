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
                Términos y Condiciones<br>de Uso
            </h1>
            <p class="text-gray-400 text-base leading-relaxed max-w-2xl">
                Al registrarse y utilizar la plataforma SJI Escuela Jurídica, usted acepta los presentes Términos y Condiciones de conformidad con la legislación colombiana vigente.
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
                        <a href="{{ route('legal.terms') }}" class="flex items-center gap-2 px-3 py-2 rounded-md font-semibold text-gold bg-navy/5 border border-gold/20">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Términos y Condiciones
                        </a>
                        <a href="{{ route('legal.cookies') }}" class="flex items-center gap-2 px-3 py-2 rounded-md text-gray-500 hover:text-ink hover:bg-navy/5 transition-colors duration-150">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Política de Cookies
                        </a>
                    </nav>

                    <div class="mt-10 p-4 bg-navy/5 border border-navy/10 rounded-lg">
                        <p class="text-[11px] font-semibold text-ink/60 uppercase tracking-wider mb-2">¿Tiene dudas?</p>
                        <p class="text-xs text-gray-500 leading-relaxed mb-3">
                            Nuestro equipo atiende consultas sobre matrícula, pagos y retractos por WhatsApp.
                        </p>
                        <a href="https://wa.me/573001234567?text=Consulta%20sobre%20Términos%20y%20Condiciones"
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

                    {{-- 1. Partes y aceptación --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">1. Partes y Aceptación de los Términos</h2>
                        <p class="legal-body">
                            Los presentes Términos y Condiciones regulan la relación contractual entre <strong>Soluciones Jurídicas e Inmobiliarias de Colombia S.A.S.</strong> (en adelante «SJI Colombia» o «el Prestador») y cualquier persona natural o jurídica (en adelante «el Usuario») que acceda, navegue o se matricule en los programas ofrecidos a través de la plataforma <strong>SJI Escuela Jurídica</strong>.
                        </p>
                        <p class="legal-body">
                            Al registrarse y usar la plataforma, el Usuario declara haber leído, entendido y aceptado íntegramente los presentes Términos, la <a href="{{ route('legal.privacy') }}" class="text-gold hover:text-gold/70 font-semibold">Política de Privacidad</a> y la <a href="{{ route('legal.cookies') }}" class="text-gold hover:text-gold/70 font-semibold">Política de Cookies</a>.
                        </p>
                    </div>

                    {{-- 2. Naturaleza del servicio --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">2. Naturaleza del Servicio Educativo</h2>
                        <p class="legal-body">
                            SJI Escuela Jurídica ofrece programas de <strong>educación continua informal</strong> en las áreas de derecho inmobiliario, propiedad horizontal y gestión jurídica aplicada, regulados por:
                        </p>
                        <ul class="legal-list">
                            <li><strong>Ley 115 de 1994</strong> (Ley General de Educación) — Educación informal.</li>
                            <li><strong>Decreto 1075 de 2015</strong> — Regulación del sector educativo.</li>
                        </ul>
                        <div class="legal-notice mt-4">
                            <p class="text-sm text-gray-700">
                                <strong>Aclaración importante:</strong> Los certificados emitidos por SJI Escuela Jurídica son de <strong>educación informal/continua</strong> y no otorgan título universitario, técnico profesional, tecnológico ni posgrado reconocido por el Ministerio de Educación Nacional. Su validez es profesional y de desarrollo personal, con verificación digital mediante código QR de autenticidad.
                            </p>
                        </div>
                    </div>

                    {{-- 3. Registro y cuentas --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">3. Registro de Usuario y Seguridad</h2>
                        <ul class="legal-list">
                            <li>El registro requiere ser mayor de <strong>18 años</strong> y proporcionar información veraz, completa y actualizada.</li>
                            <li>El Usuario es responsable de mantener la confidencialidad de sus credenciales de acceso y de toda actividad realizada bajo su cuenta.</li>
                            <li>SJI Colombia no será responsable por pérdidas derivadas del uso no autorizado de una cuenta por parte de terceros cuando sea imputable al Usuario.</li>
                            <li>SJI Colombia se reserva el derecho de suspender o cancelar cuentas que incumplan los presentes Términos o la normativa colombiana aplicable.</li>
                        </ul>
                    </div>

                    {{-- 4. Matrículas y pagos --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">4. Matrículas, Precios y Pagos</h2>
                        <p class="legal-body">
                            Todos los precios publicados están expresados en <strong>pesos colombianos (COP)</strong>, incluido el IVA cuando aplique.
                        </p>
                        <p class="legal-body">
                            Los pagos se procesan exclusivamente a través de <strong>Bold.co</strong>, pasarela de pago habilitada en Colombia, que soporta:
                        </p>
                        <ul class="legal-list">
                            <li>Tarjetas débito y crédito (Visa, Mastercard).</li>
                            <li>PSE — Pago Seguro en Línea (débito a cuenta bancaria).</li>
                            <li>Nequi y Bancolombia (a convenir con el Prestador).</li>
                        </ul>
                        <p class="legal-body">
                            SJI Colombia <strong>no almacena</strong> ningún dato de tarjeta de crédito o débito en sus servidores. Toda la gestión de datos financieros sensibles recae exclusivamente en Bold, certificado bajo estándares PCI-DSS.
                        </p>
                    </div>

                    {{-- 5. Retracto y reembolsos --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">5. Política de Retracto y Reembolsos</h2>
                        <p class="legal-body">
                            Conforme al <strong>artículo 47 de la Ley 1480 de 2011</strong> (Estatuto del Consumidor), cuando la matrícula se haya realizado mediante comercio electrónico, el Usuario tiene derecho a retractarse dentro de los <strong>cinco (5) días hábiles</strong> siguientes a la confirmación de la transacción, siempre que <strong>no haya accedido al contenido del curso</strong>.
                        </p>
                        <div class="legal-table-wrapper">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Condición</th>
                                        <th>¿Aplica reembolso?</th>
                                        <th>Procedimiento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Solicitud dentro de 5 días hábiles y sin acceso al curso</td>
                                        <td><span class="text-green-600 font-semibold">Sí — Reembolso total</span></td>
                                        <td>Comunicarse por WhatsApp; devolución en 5–10 días hábiles vía Bold</td>
                                    </tr>
                                    <tr>
                                        <td>Solicitud después de 5 días hábiles o con acceso al curso</td>
                                        <td><span class="text-red-600 font-semibold">No aplica</span></td>
                                        <td>—</td>
                                    </tr>
                                    <tr>
                                        <td>Cancelación por parte de SJI Colombia (fuerza mayor)</td>
                                        <td><span class="text-green-600 font-semibold">Sí — Reembolso total o crédito</span></td>
                                        <td>Notificación al correo registrado; reembolso en 10 días hábiles</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- 6. Propiedad intelectual --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">6. Propiedad Intelectual</h2>
                        <p class="legal-body">
                            Todo el contenido disponible en la plataforma — incluyendo materiales didácticos, presentaciones, minutas jurídicas, videos, audios y herramientas descargables — es propiedad exclusiva de SJI Colombia o de sus docentes y es cedido con licencia de uso personal, no exclusiva e intransferible.
                        </p>
                        <div class="legal-notice">
                            <p class="text-sm text-gray-700">
                                <strong>Prohibiciones expresas:</strong> Queda terminantemente prohibido reproducir, modificar, distribuir, comercializar, grabar, transmitir en vivo o compartir públicamente cualquier material del curso sin autorización escrita previa de SJI Colombia. El incumplimiento dará lugar a las acciones legales pertinentes bajo la Ley 23 de 1982 (Derechos de Autor) y la Ley 1032 de 2006.
                            </p>
                        </div>
                    </div>

                    {{-- 7. Certificados --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">7. Certificados Digitales</h2>
                        <p class="legal-body">
                            Al completar satisfactoriamente el programa, SJI Colombia emitirá un <strong>certificado digital de formación continua</strong> con:
                        </p>
                        <ul class="legal-list">
                            <li>Código único de verificación QR de autenticidad.</li>
                            <li>Página pública de verificación (<a href="{{ route('certificates.verify') }}" class="text-gold hover:text-gold/70 font-semibold">/verificar</a>).</li>
                            <li>Descarga en formato PDF de alta calidad.</li>
                        </ul>
                        <p class="legal-body">
                            Los certificados no serán emitidos cuando el Usuario haya solicitado el retracto o existan saldos pendientes de pago.
                        </p>
                    </div>

                    {{-- 8. Limitación de responsabilidad --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">8. Limitación de Responsabilidad</h2>
                        <p class="legal-body">
                            SJI Colombia no será responsable por:
                        </p>
                        <ul class="legal-list">
                            <li>Interrupciones del servicio debidas a fuerza mayor, mantenimiento programado o fallos de terceros proveedores de infraestructura.</li>
                            <li>Resultados profesionales, laborales o económicos derivados de la aplicación del conocimiento adquirido en los cursos.</li>
                            <li>Pérdida o filtración de datos causada por acciones fraudulentas o negligentes del propio Usuario.</li>
                        </ul>
                    </div>

                    {{-- 9. Legislación y jurisdicción --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">9. Legislación Aplicable y Jurisdicción</h2>
                        <p class="legal-body">
                            Los presentes Términos y Condiciones se rigen exclusivamente por las leyes de la <strong>República de Colombia</strong>. Cualquier controversia que surja de la interpretación o ejecución de este acuerdo se someterá a la jurisdicción de los <strong>jueces competentes del Distrito Judicial de Santa Marta, Magdalena</strong>, sin perjuicio de las competencias de la Superintendencia de Industria y Comercio (SIC) en materia de consumidor.
                        </p>
                    </div>

                    {{-- 10. Modificaciones --}}
                    <div class="mb-12">
                        <h2 class="legal-heading">10. Modificaciones a los Términos</h2>
                        <p class="legal-body">
                            SJI Colombia se reserva el derecho de actualizar los presentes Términos en cualquier momento. Los cambios materiales serán notificados con al menos <strong>10 días hábiles de anticipación</strong> al correo registrado del Usuario. El uso continuado de la plataforma tras la notificación constituye aceptación tácita de las modificaciones.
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
.legal-list {
    list-style: none;
    padding: 0;
    margin: 0 0 1rem;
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
.legal-notice {
    background: #fef9f0;
    border: 1px solid #B99A5B33;
    border-radius: 6px;
    padding: 0.875rem 1rem;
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
