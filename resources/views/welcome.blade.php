@extends('layouts.app')

@section('title', 'Cursos de Derecho Inmobiliario y Propiedad Horizontal en Colombia | SJI Escuela Jurídica')
@section('meta_description', 'Formación jurídica especializada en propiedad horizontal y derecho inmobiliario. Clases en vivo, casos reales y certificado digital verificable. Inscripciones abiertas.')

@section('content')

    {{-- ═══════════════════════════════════════════════
         HERO — Dynamic Slider (managed via Filament)
    ═══════════════════════════════════════════════ --}}
    @php
        $heroSlides = $slides ?? collect();
        $heroSettings = $heroSettings ?? \App\Models\HeroSetting::current();
        $heightConfig = $heroSettings->resolveHeightConfig();

        // Graceful fallback: one synthetic slide from the current static banner
        if ($heroSlides->isEmpty()) {
            $heroSlides = collect([(object)[
                'eyebrow'           => 'Inscripciones Abiertas',
                'title'             => 'Formación Jurídica en Propiedad Horizontal para la',
                'title_highlight'   => 'Práctica Real',
                'paragraph'         => 'Domina el régimen de propiedad horizontal y el derecho inmobiliario colombiano con clases en vivo, casos reales de asambleas y copropiedades, y un certificado digital verificable que respalda tu ejercicio profesional.',
                'image_url'         => asset('images/01-banner-sji-escuela.webp'),
                'image_alt'         => 'Estudiante y abogada analizando casos de propiedad horizontal — SJI Escuela Jurídica',
                'display_seconds'   => 6,
                'btn1_label'        => 'Ver Programas Disponibles',
                'btn1_url'          => url('/cursos'),
                'btn1_style'        => 'gold',
                'btn2_label'        => 'Verificar Certificado',
                'btn2_url'          => url('/verificar'),
                'btn2_style'        => 'outline',
                'show_text_overlay' => true,
                'show_logo'         => true,
                'overlay_opacity'   => null,
                'custom_logo_path'  => null,
                'has_btn1'          => true,
                'has_btn2'          => true,
            ]]);
        }
        $slidesJson = $heroSlides->map(fn($s) => [
            'display_seconds' => (int) ($s->display_seconds ?? 6),
        ])->values()->toJson();
    @endphp

    <section
        class="bg-navy relative overflow-hidden flex flex-col justify-center {{ $heightConfig['class'] }}"
        @if(!empty($heightConfig['style'])) style="{{ $heightConfig['style'] }}" @endif
        x-data="heroSlider({{ $slidesJson }})"
        x-init="init()"
        @mouseenter="pause()"
        @mouseleave="resume()"
        aria-label="Banner principal"
        aria-live="polite"
    >
        {{-- ── Slides ─────────────────────────────────────── --}}
        @foreach ($heroSlides as $index => $slide)
            @php
                $effectiveOverlay = $slide->overlay_opacity !== null
                    ? (int) $slide->overlay_opacity
                    : (int) ($heroSettings->overlay_opacity ?? 35);
                $overlayPct = max(0, min(100, $effectiveOverlay));
                $overlayDecimal = $overlayPct / 100;

                // Navy gradient alpha values based on chosen opacity percentage
                $fromAlpha   = round(min(1.0, $overlayDecimal * 1.35), 2);
                $viaAlpha    = round(min(1.0, $overlayDecimal * 0.75), 2);
                $toAlpha     = round(min(1.0, $overlayDecimal * 0.20), 2);
                $bottomAlpha = round(min(1.0, $overlayDecimal * 0.60), 2);

                // Logo determination (centralized in Ajustes del Hero)
                $shouldShowLogo = $heroSettings->show_logo ?? true;
                $slideLogoUrl   = $shouldShowLogo ? $heroSettings->effective_logo_url : null;
            @endphp
            <div
                class="{{ $index === 0 ? 'relative flex-1' : 'absolute inset-0' }} w-full min-h-[inherit] flex flex-col justify-center"
                x-show="current === {{ $index }}"
                x-transition:enter="transition-opacity duration-1000 ease-in-out"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-1000 ease-in-out"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-cloak
                role="group"
                aria-roledescription="slide"
                aria-label="Slide {{ $index + 1 }} de {{ $heroSlides->count() }}"
            >
                {{-- Background Image & Configurable Navy Overlay (always spans 100% of banner height) --}}
                <div class="absolute inset-0 z-0 pointer-events-none select-none">
                    <img
                        src="{{ $slide->image_url }}"
                        alt="{{ $slide->image_alt }}"
                        class="w-full h-full object-cover object-right lg:object-center opacity-100"
                        @if($index === 0) loading="eager" fetchpriority="high" @else loading="lazy" @endif
                    >
                    @if($overlayPct > 0)
                        <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to right, rgba(11,23,38,{{ $fromAlpha }}) 0%, rgba(11,23,38,{{ $viaAlpha }}) 55%, rgba(11,23,38,{{ $toAlpha }}) 100%);"></div>
                        <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(11,23,38,{{ $bottomAlpha }}) 0%, transparent 60%);"></div>
                    @endif
                </div>

                {{-- Decorative circle --}}
                <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-white/[0.02] rounded-full -translate-y-1/2 translate-x-1/3 z-0 pointer-events-none"></div>

                {{-- Content --}}
                <div class="relative z-10 max-w-editorial mx-auto px-6 lg:px-8 w-full {{ $heightConfig['padding'] }}">

                    {{-- Logo --}}
                    @if ($shouldShowLogo && $slideLogoUrl)
                        <div class="mb-8">
                            <img src="{{ $slideLogoUrl }}"
                                 alt="SJI Escuela Jurídica"
                                 style="height: {{ $heroSettings->logo_height_px ?? 48 }}px;"
                                 class="w-auto object-contain drop-shadow-md">
                        </div>
                    @endif

                    {{-- Text overlay --}}
                    @if ($slide->show_text_overlay ?? true)
                        <div class="max-w-3xl">
                            {{-- Eyebrow --}}
                            @if (!empty($slide->eyebrow))
                                <div class="flex items-center gap-3 mb-8">
                                    <div class="gold-line"></div>
                                    <span class="text-gold text-[11px] font-bold tracking-[0.2em] uppercase">
                                        {{ $slide->eyebrow }}
                                    </span>
                                </div>
                            @endif

                            {{-- Heading --}}
                            <h1 class="font-display text-4xl sm:text-5xl lg:text-[64px] text-white leading-[1.1] mb-8 tracking-tight">
                                {{ $slide->title }}
                                @if (!empty($slide->title_highlight))
                                    <br><em class="text-gold not-italic">{{ $slide->title_highlight }}</em>
                                @endif
                            </h1>

                            {{-- Paragraph --}}
                            @if (!empty($slide->paragraph))
                                <p class="text-lg lg:text-xl text-gray-400 leading-relaxed mb-10 max-w-2xl font-light">
                                    {{ $slide->paragraph }}
                                </p>
                            @endif

                            {{-- CTAs --}}
                            @php
                                $hasBtn1 = !empty($slide->btn1_label) && !empty($slide->btn1_url);
                                $hasBtn2 = !empty($slide->btn2_label) && !empty($slide->btn2_url);
                            @endphp
                            @if ($hasBtn1 || $hasBtn2)
                                <div class="flex flex-wrap gap-4">
                                    @if ($hasBtn1)
                                        <a href="{{ $slide->btn1_url }}"
                                           class="{{ $slide->btn1_style === 'gold' ? 'btn-gold' : 'btn-outline !border-white/30 !text-white hover:!bg-white/10 hover:!border-white/50' }}">
                                            {{ $slide->btn1_label }}
                                        </a>
                                    @endif
                                    @if ($hasBtn2)
                                        <a href="{{ $slide->btn2_url }}"
                                           class="{{ $slide->btn2_style === 'gold' ? 'btn-gold' : 'btn-outline !border-white/30 !text-white hover:!bg-white/10 hover:!border-white/50' }}">
                                            {{ $slide->btn2_label }}
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        {{-- ── Navigation Dots (only when > 1 slide) ──── --}}
        @if ($heroSlides->count() > 1)
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2" role="tablist" aria-label="Navegación de slides">
                @foreach ($heroSlides as $index => $slide)
                    <button
                        role="tab"
                        :aria-selected="current === {{ $index }}"
                        :aria-label="'Ir al slide {{ $index + 1 }}'"
                        @click="goTo({{ $index }})"
                        class="transition-all duration-300 rounded-full"
                        :class="current === {{ $index }}
                            ? 'w-6 h-2 bg-gold'
                            : 'w-2 h-2 bg-white/40 hover:bg-white/70'"
                    ></button>
                @endforeach

                {{-- Pause / Play --}}
                <button
                    @click="togglePause()"
                    class="ml-3 text-white/50 hover:text-white transition-colors"
                    :aria-label="paused ? 'Reanudar carrusel' : 'Pausar carrusel'"
                    :title="paused ? 'Reanudar' : 'Pausar'"
                >
                    <svg x-show="!paused" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                    </svg>
                    <svg x-show="paused" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7L8 5z"/>
                    </svg>
                </button>
            </div>
        @endif
    </section>

    {{-- ── heroSlider Alpine component ─────────────────── --}}
    <script>
        function heroSlider(slides) {
            return {
                slides:  slides,          // [{ display_seconds: n }, ...]
                current: 0,
                paused:  false,
                _timer:  null,
                _reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,

                init() {
                    if (this.slides.length > 1 && !this._reducedMotion) {
                        this._schedule();
                    }
                },

                _schedule() {
                    const seconds = (this.slides[this.current]?.display_seconds ?? 6) * 1000;
                    clearTimeout(this._timer);
                    this._timer = setTimeout(() => {
                        if (!this.paused) this.next();
                    }, seconds);
                },

                next() {
                    this.current = (this.current + 1) % this.slides.length;
                    this._schedule();
                },

                goTo(index) {
                    this.current = index;
                    if (!this.paused) this._schedule();
                },

                pause()  { this.paused = true;  clearTimeout(this._timer); },
                resume() { this.paused = false; this._schedule(); },
                togglePause() {
                    this.paused ? this.resume() : this.pause();
                },
            };
        }
    </script>


    {{-- ═══════════════════════════════════════════════
         METRICS BAR — Social Proof & Credibility
    ═══════════════════════════════════════════════ --}}
    <section class="bg-white border-b border-gray-200/60 py-14 lg:py-16 sji-reveal">
        <div class="max-w-editorial mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6">
                {{-- Metric 1 --}}
                <div class="flex items-start gap-4 group">
                    <div class="w-12 h-12 rounded-subtle bg-navy flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-ink font-bold text-sm mb-1">100% En Vivo</h3>
                        <p class="text-gray-500 text-[13px] leading-relaxed">Clases interactivas en directo con resolución de casos en tiempo real.</p>
                    </div>
                </div>
                {{-- Metric 2 --}}
                <div class="flex items-start gap-4 group">
                    <div class="w-12 h-12 rounded-subtle bg-navy flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                        <h3 class="text-ink font-bold text-sm mb-1">Normativa Vigente</h3>
                        <p class="text-gray-500 text-[13px] leading-relaxed">Actualizado con la jurisprudencia más reciente y el régimen legal colombiano (Ley 675 de 2001).</p>
                    </div>
                </div>
                {{-- Metric 3 --}}
                <div class="flex items-start gap-4 group">
                    <div class="w-12 h-12 rounded-subtle bg-navy flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-ink font-bold text-sm mb-1">Certificación QR</h3>
                        <p class="text-gray-500 text-[13px] leading-relaxed">Diplomas con código único verificables públicamente por terceros.</p>
                    </div>
                </div>
                {{-- Metric 4 --}}
                <div class="flex items-start gap-4 group">
                    <div class="w-12 h-12 rounded-subtle bg-navy flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-ink font-bold text-sm mb-1">Docencia Experta</h3>
                        <p class="text-gray-500 text-[13px] leading-relaxed">Abogados y directores con ejercicio litigioso y administrativo comprobado.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════
         COURSES — Editorial cards on Ivory surface
    ═══════════════════════════════════════════════ --}}
    <section class="bg-ivory py-24">
        <div class="max-w-editorial mx-auto px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="mb-16 sji-reveal">
                <div class="flex items-center gap-3 mb-4">
                    <div class="gold-line"></div>
                    <span class="text-gold text-[11px] font-bold tracking-[0.2em] uppercase">Programas Académicos</span>
                </div>
                <h2 class="font-display text-3xl lg:text-[42px] text-ink leading-tight tracking-tight">
                    Cursos de Propiedad Horizontal y Derecho Inmobiliario Disponibles
                </h2>
            </div>

            {{-- Course Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($courses as $course)
                    <a href="{{ route('courses.show', $course->slug) }}" class="card-editorial group block overflow-hidden sji-reveal">
                        {{-- Cover --}}
                        <div class="h-48 bg-navy relative overflow-hidden">
                            @if ($course->cover_image_path)
                                <img src="{{ Storage::url($course->cover_image_path) }}" alt="{{ $course->title }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-300">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                            @endif
                            {{-- Status --}}
                            <div class="absolute top-4 left-4">
                                @if ($course->status === 'published')
                                    <span class="inline-flex items-center gap-1.5 bg-white/95 text-ink text-[11px] font-bold px-3 py-1 rounded-subtle uppercase tracking-wider">
                                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                        Disponible
                                    </span>
                                @elseif ($course->status === 'in_progress')
                                    <span class="inline-flex items-center gap-1.5 bg-gold text-white text-[11px] font-bold px-3 py-1 rounded-subtle uppercase tracking-wider">
                                        En Curso
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-6">
                            {{-- Meta row --}}
                            <div class="flex items-center gap-3 text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-3">
                                <span>{{ $course->hours_intensity }}h intensidad</span>
                                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                <span>{{ $course->sessions->count() }} sesiones</span>
                            </div>

                            {{-- Title --}}
                            <h3 class="font-display text-lg text-ink leading-snug mb-3 group-hover:text-navy transition-colors">
                                {{ $course->title }}
                            </h3>

                            {{-- Description --}}
                            <p class="text-sm text-gray-500 leading-relaxed line-clamp-2 mb-5">{{ $course->short_description }}</p>

                            {{-- Teacher --}}
                            @if ($course->teacher)
                                <p class="text-[12px] text-gray-400 font-medium mb-5">
                                    Prof. {{ $course->teacher->name }}
                                </p>
                            @endif

                            {{-- Footer: Price + Link --}}
                            <div class="flex items-center justify-between pt-5 border-t border-gray-200/80">
                                <div>
                                    <span class="text-xl font-bold text-ink">${{ number_format($course->price_cop, 0, ',', '.') }}</span>
                                    <span class="text-[11px] text-gray-400 ml-1 font-medium">COP</span>
                                    <span class="block text-[11px] text-gold-600 font-medium mt-0.5">· Incluye certificado digital verificable</span>
                                </div>
                                <span class="text-[12px] font-bold text-gold uppercase tracking-wider group-hover:text-gold-600 transition-colors flex items-center gap-1">
                                    Ver programa
                                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-20">
                        <div class="gold-line mx-auto mb-6"></div>
                        <h3 class="font-display text-2xl text-ink mb-2">Próximamente</h3>
                        <p class="text-gray-400 text-sm">Estamos preparando nuevos programas académicos.</p>
                    </div>
                @endforelse
            </div>

            {{-- View all CTA --}}
            @if ($courses->count() >= 6)
                <div class="text-center mt-12">
                    <a href="{{ url('/cursos') }}" class="btn-outline">Ver Todos los Programas</a>
                </div>
            @endif
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════
         BENTO GRID — «Por Qué Formarse en SJI»
    ═══════════════════════════════════════════════ --}}
    <section id="por-que-sji" class="bg-white py-24 lg:py-32">
        <div class="max-w-editorial mx-auto px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="mb-16 sji-reveal">
                <div class="flex items-center gap-3 mb-4">
                    <div class="gold-line"></div>
                    <span class="text-gold text-[11px] font-bold tracking-[0.2em] uppercase">Diferenciadores Clave</span>
                </div>
                <h2 class="font-display text-3xl lg:text-[42px] text-ink leading-tight tracking-tight max-w-2xl">
                    Educación Jurídica Pensada para el Ejercicio Profesional
                </h2>
            </div>

            {{-- Asymmetric Bento Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6 lg:gap-5">
                {{-- Block 1: Large — Casos Reales --}}
                <div class="lg:col-span-7 sji-reveal">
                    <div class="bento-shell h-full">
                        <div class="bento-core bg-navy p-8 lg:p-10 flex flex-col justify-between min-h-[280px]">
                            <div>
                                <span class="inline-block text-gold text-[10px] font-bold tracking-[0.2em] uppercase border border-gold/20 rounded-full px-3 py-1 mb-6">Metodología</span>
                                <h3 class="font-display text-2xl lg:text-[28px] text-white leading-snug mb-4">Enfoque en Casos Reales</h3>
                                <p class="text-gray-400 text-[15px] leading-relaxed max-w-lg">Analiza asambleas reales, conflictos entre copropietarios y contratos de arrendamiento complejos. Sales preparado para resolver el mismo lunes lo que aprendiste el fin de semana.</p>
                            </div>
                            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-white/10">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V9a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 01-2 2h-2z"/></svg>
                                <span class="text-white/60 text-sm font-medium">Casos reales de jurisprudencia colombiana</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Block 2: Small — Documentos Descargables --}}
                <div class="lg:col-span-5 sji-reveal">
                    <div class="bento-shell h-full">
                        <div class="bento-core bg-ivory p-8 lg:p-10 flex flex-col justify-between min-h-[280px]">
                            <div>
                                <span class="inline-block text-gold text-[10px] font-bold tracking-[0.2em] uppercase border border-gold/20 rounded-full px-3 py-1 mb-6">Recursos</span>
                                <h3 class="font-display text-2xl text-ink leading-snug mb-4">Documentos y Minutas Descargables</h3>
                                <p class="text-gray-500 text-[15px] leading-relaxed">Plantillas editables de actas, reglamentos y demandas listas para uso profesional inmediato en tu despacho o copropiedad.</p>
                            </div>
                            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-300/50">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span class="text-gray-400 text-sm font-medium">Formatos listos para descargar</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Block 3: Small — Docentes que Litigan --}}
                <div class="lg:col-span-5 sji-reveal">
                    <div class="bento-shell h-full">
                        <div class="bento-core bg-ivory p-8 lg:p-10 flex flex-col justify-between min-h-[260px]">
                            <div>
                                <span class="inline-block text-gold text-[10px] font-bold tracking-[0.2em] uppercase border border-gold/20 rounded-full px-3 py-1 mb-6">Docentes</span>
                                <h3 class="font-display text-2xl text-ink leading-snug mb-4">Docentes que Litigan y Administran</h3>
                                <p class="text-gray-500 text-[15px] leading-relaxed">No solo teóricos, sino profesionales en ejercicio activo con despachos propios y carteras de clientes reales.</p>
                            </div>
                            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-300/50">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span class="text-gray-400 text-sm font-medium">Experiencia profesional verificable</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Block 4: Large — Certificación QR --}}
                <div class="lg:col-span-7 sji-reveal">
                    <div class="bento-shell h-full">
                        <div class="bento-core bg-navy p-8 lg:p-10 flex flex-col justify-between min-h-[260px]">
                            <div>
                                <span class="inline-block text-gold text-[10px] font-bold tracking-[0.2em] uppercase border border-gold/20 rounded-full px-3 py-1 mb-6">Certificación</span>
                                <h3 class="font-display text-2xl lg:text-[28px] text-white leading-snug mb-4">Validación Institucional Inmediata</h3>
                                <p class="text-gray-400 text-[15px] leading-relaxed max-w-lg">Diploma digital oficial con código QR y validación pública instantánea — ideal para hojas de vida, licitaciones y procesos de acreditación profesional.</p>
                            </div>
                            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-white/10">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <a href="{{ url('/verificar') }}" class="text-gold text-sm font-semibold hover:text-gold-200 transition-colors">Verificar un certificado →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════
         B2B — Capacitación Corporativa
    ═══════════════════════════════════════════════ --}}
    <section id="formacion-empresas" class="bg-ivory py-24 lg:py-32 sji-reveal">
        <div class="max-w-editorial mx-auto px-6 lg:px-8">
            <div class="bg-navy rounded-card overflow-hidden relative">
                {{-- Decorative gold line --}}
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gold"></div>
                {{-- Decorative circle --}}
                <div class="absolute -bottom-20 -right-20 w-[300px] h-[300px] bg-gold/[0.04] rounded-full pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    {{-- Left: Content --}}
                    <div class="p-10 lg:p-16 relative z-10">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="gold-line"></div>
                            <span class="text-gold text-[11px] font-bold tracking-[0.2em] uppercase">Formación para Empresas</span>
                        </div>
                        <h2 class="font-display text-3xl lg:text-[38px] text-white leading-tight tracking-tight mb-6">
                            Capacite a su Consejo de Administración o Equipo Legal
                        </h2>
                        <p class="text-gray-400 text-[15px] leading-relaxed mb-8 max-w-lg">
                            Capacitamos consejos de administración, equipos legales y firmas inmobiliarias en toda Colombia, con programas a la medida que reducen conflictos de copropiedad y fortalecen la toma de decisiones.
                        </p>
                        <ul class="space-y-3 mb-10">
                            <li class="flex items-center gap-3 text-gray-300 text-sm">
                                <span class="w-1.5 h-1.5 bg-gold rounded-full shrink-0"></span>
                                Diagnóstico previo de su organización para diseñar el programa exacto que necesita
                            </li>
                            <li class="flex items-center gap-3 text-gray-300 text-sm">
                                <span class="w-1.5 h-1.5 bg-gold rounded-full shrink-0"></span>
                                Certificación grupal con diplomas individuales verificables
                            </li>
                            <li class="flex items-center gap-3 text-gray-300 text-sm">
                                <span class="w-1.5 h-1.5 bg-gold rounded-full shrink-0"></span>
                                Sesiones fuera de horario laboral para no afectar su operación
                            </li>
                        </ul>
                        <a href="https://wa.me/573001234567?text=Hola%2C%20quisiera%20información%20sobre%20capacitación%20corporativa%20para%20mi%20empresa" target="_blank" class="btn-gold inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                            Solicitar Propuesta Institucional
                        </a>
                        <p class="text-xs text-gray-400 mt-4">
                            Todos nuestros programas empresariales son <span class="text-gold font-medium">100% a la medida</span>.
                        </p>
                    </div>

                    {{-- Right: Visual summary --}}
                    <div class="hidden lg:flex items-center justify-center p-12 relative">
                        <div class="grid grid-cols-2 gap-4 w-full max-w-xs">
                            <div class="bg-white/[0.06] border border-white/10 rounded-card p-5 text-center">
                                <span class="block font-display text-3xl text-gold mb-1">+50</span>
                                <span class="text-gray-400 text-[11px] font-semibold uppercase tracking-wider">Organizaciones</span>
                            </div>
                            <div class="bg-white/[0.06] border border-white/10 rounded-card p-5 text-center">
                                <span class="block font-display text-3xl text-gold mb-1">98%</span>
                                <span class="text-gray-400 text-[11px] font-semibold uppercase tracking-wider">Satisfacción</span>
                            </div>
                            <div class="col-span-2 bg-white/[0.04] border border-gold/20 rounded-card p-5 text-center">
                                <span class="block text-gold text-xs font-bold uppercase tracking-widest mb-1">Metodología Aplicada</span>
                                <span class="text-gray-300 text-[13px] leading-snug block">Casos prácticos de asambleas y normativa Ley 675</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════
         FAQ — Preguntas Frecuentes (Alpine.js Accordion)
    ═══════════════════════════════════════════════ --}}
    <section id="preguntas-frecuentes" class="bg-white py-24 lg:py-32">
        <div class="max-w-editorial mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
                {{-- Left: Header --}}
                <div class="lg:col-span-4 sji-reveal">
                    <div class="lg:sticky lg:top-[120px]">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="gold-line"></div>
                            <span class="text-gold text-[11px] font-bold tracking-[0.2em] uppercase">Soporte</span>
                        </div>
                        <h2 class="font-display text-3xl lg:text-[38px] text-ink leading-tight tracking-tight mb-6">
                            Preguntas Frecuentes
                        </h2>
                        <p class="text-gray-500 text-[15px] leading-relaxed mb-8">
                            Respondemos las dudas más comunes antes de que tenga que preguntar.
                        </p>
                        <a href="https://wa.me/573001234567?text=Hola%2C%20tengo%20una%20pregunta%20sobre%20los%20cursos" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold text-[#25D366] hover:text-[#1fb855] transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                            ¿Otra pregunta? Escríbanos
                        </a>
                    </div>
                </div>

                {{-- Right: Accordion --}}
                <div class="lg:col-span-8 sji-reveal" x-data="{ active: null }">
                    <div class="space-y-3">
                        {{-- FAQ 1 --}}
                        <div class="border border-gray-200/80 rounded-card overflow-hidden transition-colors" :class="active === 1 ? 'border-gold/40 bg-ivory/50' : 'bg-white'">
                            <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-6 text-left group">
                                <span class="font-semibold text-ink text-[15px] pr-4">¿Qué validez legal tiene el certificado emitido en Colombia?</span>
                                <span class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center shrink-0 transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]" :class="active === 1 ? 'bg-gold border-gold rotate-180' : 'group-hover:border-gold/50'">
                                    <svg class="w-4 h-4 transition-colors" :class="active === 1 ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div x-show="active === 1" x-collapse x-cloak class="px-6 pb-6">
                                <p class="text-gray-500 text-[14px] leading-relaxed">Se expide como certificación oficial de formación continua bajo la normativa colombiana, con código único QR y validación pública en línea para que consejos, juzgados y clientes verifiquen su autenticidad al instante.</p>
                            </div>
                        </div>

                        {{-- FAQ 2 --}}
                        <div class="border border-gray-200/80 rounded-card overflow-hidden transition-colors" :class="active === 2 ? 'border-gold/40 bg-ivory/50' : 'bg-white'">
                            <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-6 text-left group">
                                <span class="font-semibold text-ink text-[15px] pr-4">¿Los cursos de propiedad horizontal tienen validez para acreditación ante consejos de administración?</span>
                                <span class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center shrink-0 transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]" :class="active === 2 ? 'bg-gold border-gold rotate-180' : 'group-hover:border-gold/50'">
                                    <svg class="w-4 h-4 transition-colors" :class="active === 2 ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div x-show="active === 2" x-collapse x-cloak class="px-6 pb-6">
                                <p class="text-gray-500 text-[14px] leading-relaxed">Sí. Nuestros certificados respaldan su idoneidad técnica y jurídica ante consejos de administración, asambleas de copropietarios y aseguradoras, demostrando conocimiento actualizado en la Ley 675 de 2001 y jurisprudencia vigente.</p>
                            </div>
                        </div>

                        {{-- FAQ 3 --}}
                        <div class="border border-gray-200/80 rounded-card overflow-hidden transition-colors" :class="active === 3 ? 'border-gold/40 bg-ivory/50' : 'bg-white'">
                            <button @click="active = active === 3 ? null : 3" class="w-full flex items-center justify-between p-6 text-left group">
                                <span class="font-semibold text-ink text-[15px] pr-4">¿Puedo tomar el curso si no soy abogado, sino administrador de propiedad horizontal?</span>
                                <span class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center shrink-0 transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]" :class="active === 3 ? 'bg-gold border-gold rotate-180' : 'group-hover:border-gold/50'">
                                    <svg class="w-4 h-4 transition-colors" :class="active === 3 ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div x-show="active === 3" x-collapse x-cloak class="px-6 pb-6">
                                <p class="text-gray-500 text-[14px] leading-relaxed">Totalmente. El contenido está estructurado para que administradores, consejeros, contadores y miembros de comités de convivencia adquieran criterio jurídico aplicable a situaciones reales de asamblea y cartera, sin tecnicismos innecesarios.</p>
                            </div>
                        </div>

                        {{-- FAQ 4 --}}
                        <div class="border border-gray-200/80 rounded-card overflow-hidden transition-colors" :class="active === 4 ? 'border-gold/40 bg-ivory/50' : 'bg-white'">
                            <button @click="active = active === 4 ? null : 4" class="w-full flex items-center justify-between p-6 text-left group">
                                <span class="font-semibold text-ink text-[15px] pr-4">¿Qué sucede si no puedo asistir a una clase en vivo?</span>
                                <span class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center shrink-0 transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]" :class="active === 4 ? 'bg-gold border-gold rotate-180' : 'group-hover:border-gold/50'">
                                    <svg class="w-4 h-4 transition-colors" :class="active === 4 ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div x-show="active === 4" x-collapse x-cloak class="px-6 pb-6">
                                <p class="text-gray-500 text-[14px] leading-relaxed">El material de soporte, las grabaciones completas, diapositivas y guías del docente quedan alojados en su Aula Virtual con acceso de por vida. Podrá repasar cada sesión a su propio ritmo.</p>
                            </div>
                        </div>

                        {{-- FAQ 5 --}}
                        <div class="border border-gray-200/80 rounded-card overflow-hidden transition-colors" :class="active === 5 ? 'border-gold/40 bg-ivory/50' : 'bg-white'">
                            <button @click="active = active === 5 ? null : 5" class="w-full flex items-center justify-between p-6 text-left group">
                                <span class="font-semibold text-ink text-[15px] pr-4">¿Cómo accedo al aula una vez realizado el pago?</span>
                                <span class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center shrink-0 transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]" :class="active === 5 ? 'bg-gold border-gold rotate-180' : 'group-hover:border-gold/50'">
                                    <svg class="w-4 h-4 transition-colors" :class="active === 5 ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div x-show="active === 5" x-collapse x-cloak class="px-6 pb-6">
                                <p class="text-gray-500 text-[14px] leading-relaxed">El acceso se habilita de inmediato. Recibirá un correo con sus credenciales y podrá ingresar a «Mis Cursos» en cualquier momento desde su computador o dispositivo móvil.</p>
                            </div>
                        </div>

                        {{-- FAQ 6 --}}
                        <div class="border border-gray-200/80 rounded-card overflow-hidden transition-colors" :class="active === 6 ? 'border-gold/40 bg-ivory/50' : 'bg-white'">
                            <button @click="active = active === 6 ? null : 6" class="w-full flex items-center justify-between p-6 text-left group">
                                <span class="font-semibold text-ink text-[15px] pr-4">¿Qué métodos de pago reciben en Colombia?</span>
                                <span class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center shrink-0 transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]" :class="active === 6 ? 'bg-gold border-gold rotate-180' : 'group-hover:border-gold/50'">
                                    <svg class="w-4 h-4 transition-colors" :class="active === 6 ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div x-show="active === 6" x-collapse x-cloak class="px-6 pb-6">
                                <p class="text-gray-500 text-[14px] leading-relaxed">Pagos 100% seguros mediante Bold con PSE, tarjetas de crédito y débito, Nequi, Daviplata y Botón Bancolombia sin comisiones adicionales.</p>
                            </div>
                        </div>

                        {{-- FAQ 7 --}}
                        <div class="border border-gray-200/80 rounded-card overflow-hidden transition-colors" :class="active === 7 ? 'border-gold/40 bg-ivory/50' : 'bg-white'">
                            <button @click="active = active === 7 ? null : 7" class="w-full flex items-center justify-between p-6 text-left group">
                                <span class="font-semibold text-ink text-[15px] pr-4">¿Emiten factura electrónica para copropiedades o empresas?</span>
                                <span class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center shrink-0 transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]" :class="active === 7 ? 'bg-gold border-gold rotate-180' : 'group-hover:border-gold/50'">
                                    <svg class="w-4 h-4 transition-colors" :class="active === 7 ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div x-show="active === 7" x-collapse x-cloak class="px-6 pb-6">
                                <p class="text-gray-500 text-[14px] leading-relaxed">Sí. Emitimos factura electrónica válida ante la DIAN para la contabilidad de su copropiedad o empresa, y estructuramos cotizaciones institucionales para aprobación en asamblea o junta.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════
         CTA — Asesoría Académica Personalizada
     ═══════════════════════════════════════════════ --}}
    <section class="bg-ivory py-24 sji-reveal">
        <div class="max-w-editorial mx-auto px-6 lg:px-8">
            <div class="bg-navy rounded-card p-12 lg:p-20 relative overflow-hidden">
                {{-- Decorative gold line --}}
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gold"></div>
                {{-- Decorative element --}}
                <div class="absolute -top-16 -right-16 w-[250px] h-[250px] bg-gold/[0.03] rounded-full pointer-events-none"></div>

                <div class="max-w-2xl mx-auto text-center relative z-10">
                    <span class="text-gold text-[11px] font-bold tracking-[0.2em] uppercase mb-6 block">Asesoría Académica</span>
                    <h2 class="font-display text-3xl lg:text-4xl text-white leading-tight mb-6">
                        ¿No está seguro qué programa se adapta<br class="hidden sm:block"> a su copropiedad o despacho?
                    </h2>
                    <p class="text-gray-400 leading-relaxed mb-10 text-[15px]">
                        Nuestros asesores jurídicos y académicos le orientan sin costo en la elección del plan de formación más adecuado para su equipo.
                    </p>
                    <a href="https://wa.me/573001234567?text=Hola%2C%20quisiera%20asesoría%20para%20elegir%20el%20programa%20adecuado" target="_blank" class="inline-flex items-center gap-3 bg-[#25D366] hover:bg-[#1fb855] text-white font-semibold text-sm px-8 py-3.5 rounded-subtle transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] hover:translate-y-[-1px] hover:shadow-lg hover:shadow-[#25D366]/20">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        Hablar con un Asesor Académico
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Schema.org JSON-LD Structured Data for SEO --}}
    @php
        $faqItems = [
            [
                'question' => '¿Qué validez legal tiene el certificado emitido en Colombia?',
                'answer'   => 'Se expide como certificación oficial de formación continua bajo la normativa colombiana, con código único QR y validación pública en línea para que consejos, juzgados y clientes verifiquen su autenticidad al instante.'
            ],
            [
                'question' => '¿Los cursos de propiedad horizontal tienen validez para acreditación ante consejos de administración?',
                'answer'   => 'Sí. Nuestros certificados respaldan su idoneidad técnica y jurídica ante consejos de administración, asambleas de copropietarios y aseguradoras, demostrando conocimiento actualizado en la Ley 675 de 2001 y jurisprudencia vigente.'
            ],
            [
                'question' => '¿Puedo tomar el curso si no soy abogado, sino administrador de propiedad horizontal?',
                'answer'   => 'Totalmente. El contenido está estructurado para que administradores, consejeros, contadores y miembros de comités de convivencia adquieran criterio jurídico aplicable a situaciones reales de asamblea y cartera, sin tecnicismos innecesarios.'
            ],
            [
                'question' => '¿Qué sucede si no puedo asistir a una clase en vivo?',
                'answer'   => 'El material de soporte, las grabaciones completas, diapositivas y guías del docente quedan alojados en su Aula Virtual con acceso de por vida. Podrá repasar cada sesión a su propio ritmo.'
            ],
            [
                'question' => '¿Cómo accedo al aula una vez realizado el pago?',
                'answer'   => 'El acceso se habilita de inmediato. Recibirá un correo con sus credenciales y podrá ingresar a «Mis Cursos» en cualquier momento desde su computador o dispositivo móvil.'
            ],
            [
                'question' => '¿Qué métodos de pago reciben en Colombia?',
                'answer'   => 'Pagos 100% seguros mediante Bold con PSE, tarjetas de crédito y débito, Nequi, Daviplata y Botón Bancolombia sin comisiones adicionales.'
            ],
            [
                'question' => '¿Emiten factura electrónica para copropiedades o empresas?',
                'answer'   => 'Sí. Emitimos factura electrónica válida ante la DIAN para la contabilidad de su copropiedad o empresa, y estructuramos cotizaciones institucionales para aprobación en asamblea o junta.'
            ],
        ];

        $schemaGraph = [
            [
                '@type' => ['EducationalOrganization', 'LocalBusiness'],
                '@id' => url('/') . '#organization',
                'name' => 'SJI Escuela Jurídica — Soluciones Jurídicas Inmobiliarias',
                'url' => url('/'),
                'logo' => asset('favicon.svg'),
                'description' => 'Escuela jurídica colombiana especializada en cursos de derecho inmobiliario y propiedad horizontal bajo la Ley 675 de 2001.',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Santa Marta',
                    'addressRegion' => 'Magdalena',
                    'addressCountry' => 'CO',
                ],
                'areaServed' => 'CO',
                'priceRange' => '$$',
            ],
            [
                '@type' => 'FAQPage',
                '@id' => url('/') . '#faq',
                'mainEntity' => array_map(function($faq) {
                    return [
                        '@type' => 'Question',
                        'name' => $faq['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $faq['answer'],
                        ],
                    ];
                }, $faqItems),
            ],
        ];

        if (isset($courses) && $courses->count() > 0) {
            foreach ($courses as $c) {
                $schemaGraph[] = [
                    '@type' => 'Course',
                    '@id' => route('courses.show', $c->slug),
                    'name' => $c->title,
                    'description' => $c->short_description ?? $c->title,
                    'url' => route('courses.show', $c->slug),
                    'provider' => [
                        '@type' => 'EducationalOrganization',
                        'name' => 'SJI Escuela Jurídica',
                        'sameAs' => url('/'),
                    ],
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => (string) $c->price_cop,
                        'priceCurrency' => 'COP',
                        'category' => 'Paid',
                    ],
                    'hasCourseInstance' => [
                        '@type' => 'CourseInstance',
                        'courseMode' => 'online',
                        'instructor' => [
                            '@type' => 'Person',
                            'name' => $c->teacher->name ?? 'Docente SJI Escuela Jurídica',
                        ],
                    ],
                ];
            }
        }
    @endphp
    @php
        $schemaContextKey = '@' . 'context';
        $schemaGraphKey   = '@' . 'graph';
        $jsonLd = [
            $schemaContextKey => 'https://schema.org',
            $schemaGraphKey   => $schemaGraph,
        ];
    @endphp
    <script type="application/ld+json">
    {!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

@endsection

@push('scripts')
<script>
    /* ── Scroll Reveal via IntersectionObserver ── */
    document.addEventListener('DOMContentLoaded', function() {
        const reveals = document.querySelectorAll('.sji-reveal');
        if (!reveals.length) return;

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('sji-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        reveals.forEach(function(el) { observer.observe(el); });
    });
</script>
@endpush
