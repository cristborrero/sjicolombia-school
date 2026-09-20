<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seeds the initial hero slide from the existing static banner.
     *
     * The image lives in public/images/ (not in Storage), so image_path
     * is left as a public-asset reference via the fallback in HeroSlide::getImageUrlAttribute().
     * When the admin replaces this slide via Filament, the path will point to
     * storage/hero/ and the accessor will serve it via Storage::url().
     */
    public function run(): void
    {
        HeroSlide::firstOrCreate(
            ['sort_order' => 0],
            [
                'eyebrow'           => 'Inscripciones Abiertas',
                'title'             => 'Formación Jurídica en Propiedad Horizontal para la',
                'title_highlight'   => 'Práctica Real',
                'paragraph'         => 'Domina el régimen de propiedad horizontal y el derecho inmobiliario colombiano con clases en vivo, casos reales de asambleas y copropiedades, y un certificado digital verificable que respalda tu ejercicio profesional.',
                'image_path'        => 'hero/01-banner-sji-escuela.webp', // will use fallback if not found in storage
                'image_alt'         => 'Estudiante y abogada analizando casos de propiedad horizontal — SJI Escuela Jurídica',
                'display_seconds'   => 6,
                'btn1_label'        => 'Ver Programas Disponibles',
                'btn1_url'          => '/cursos',
                'btn1_style'        => 'gold',
                'btn2_label'        => 'Verificar Certificado',
                'btn2_url'          => '/verificar',
                'btn2_style'        => 'outline',
                'show_text_overlay' => true,
                'show_logo'         => true,
                'is_active'         => true,
            ]
        );
    }
}
