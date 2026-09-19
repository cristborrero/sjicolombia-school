<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSetting extends Model
{
    protected $fillable = [
        'banner_height',
        'custom_height_px',
        'overlay_opacity',
        'show_logo',
        'logo_path',
        'logo_height_px',
    ];

    protected $casts = [
        'show_logo'        => 'boolean',
        'overlay_opacity'  => 'integer',
        'custom_height_px' => 'integer',
        'logo_height_px'   => 'integer',
    ];

    /**
     * Singleton accessor with default values.
     */
    public static function current(): self
    {
        return static::firstOrCreate([], [
            'banner_height'    => 'tall',
            'custom_height_px' => 760,
            'overlay_opacity'  => 35,
            'show_logo'        => true,
            'logo_path'        => null,
            'logo_height_px'   => 48,
        ]);
    }

    /**
     * Returns the full URL to the effective institutional logo.
     */
    public function getEffectiveLogoUrlAttribute(): string
    {
        if ($this->logo_path && Storage::disk('public')->exists($this->logo_path)) {
            return Storage::url($this->logo_path);
        }

        return asset('images/logos/logo-sji-school-light.svg');
    }

    /**
     * Resolve Tailwind classes and inline styles for the banner vertical height.
     */
    public function resolveHeightConfig(): array
    {
        return match ($this->banner_height) {
            'compact'    => [
                'class'   => 'min-h-[500px] lg:min-h-[560px]',
                'padding' => 'py-16 lg:py-20',
                'style'   => '',
            ],
            'standard'   => [
                'class'   => 'min-h-[560px] lg:min-h-[640px]',
                'padding' => 'py-16 lg:py-24',
                'style'   => '',
            ],
            'tall'       => [
                'class'   => 'min-h-[660px] lg:min-h-[760px]',
                'padding' => 'py-20 lg:py-28',
                'style'   => '',
            ],
            'extra_tall' => [
                'class'   => 'min-h-[760px] lg:min-h-[860px]',
                'padding' => 'py-24 lg:py-36',
                'style'   => '',
            ],
            'fullscreen' => [
                'class'   => 'min-h-screen',
                'padding' => 'py-24 lg:py-36 w-full',
                'style'   => '',
            ],
            'custom'     => [
                'class'   => '',
                'padding' => 'py-20 lg:py-28 w-full',
                'style'   => 'min-height: ' . ($this->custom_height_px ?: 760) . 'px;',
            ],
            default      => [
                'class'   => 'min-h-[660px] lg:min-h-[760px]',
                'padding' => 'py-20 lg:py-28',
                'style'   => '',
            ],
        };
    }
}
