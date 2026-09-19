<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    /**
     * Privacy & Personal Data Treatment Policy
     * (Ley 1581 de 2012 / Decreto 1377 de 2013 — Habeas Data Colombia)
     */
    public function privacy(): View
    {
        return view('legal.privacy', [
            'title'            => 'Política de Tratamiento de Datos Personales',
            'meta_description' => 'Conoce cómo SJI Colombia trata tus datos personales conforme a la Ley 1581 de 2012 (Habeas Data) y el Decreto 1377 de 2013.',
            'effective_date'   => '1 de agosto de 2025',
            'updated_date'     => '1 de septiembre de 2026',
        ]);
    }

    /**
     * Terms and Conditions of Use & Enrollment
     * (Ley 115/1994, Decreto 1075/2015, Ley 1480/2011 — Estatuto del Consumidor)
     */
    public function terms(): View
    {
        return view('legal.terms', [
            'title'            => 'Términos y Condiciones de Uso',
            'meta_description' => 'Lee los Términos y Condiciones de uso de la plataforma SJI Escuela Jurídica, incluyendo políticas de matrícula, pagos y retracto.',
            'effective_date'   => '1 de agosto de 2025',
            'updated_date'     => '1 de septiembre de 2026',
        ]);
    }

    /**
     * Cookie Policy
     */
    public function cookies(): View
    {
        return view('legal.cookies', [
            'title'            => 'Política de Cookies',
            'meta_description' => 'Información sobre el uso de cookies en la plataforma SJI Escuela Jurídica y cómo puedes administrarlas.',
            'effective_date'   => '1 de agosto de 2025',
            'updated_date'     => '1 de septiembre de 2026',
        ]);
    }
}
