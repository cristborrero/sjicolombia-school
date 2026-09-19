<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'eyebrow',
        'title',
        'title_highlight',
        'paragraph',
        'image_path',
        'image_alt',
        'display_seconds',
        'btn1_label',
        'btn1_url',
        'btn1_style',
        'btn2_label',
        'btn2_url',
        'btn2_style',
        'show_text_overlay',
        'show_logo',
        'overlay_opacity',
        'custom_logo_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'show_text_overlay' => 'boolean',
        'show_logo'         => 'boolean',
        'is_active'         => 'boolean',
        'display_seconds'   => 'integer',
        'sort_order'        => 'integer',
        'overlay_opacity'   => 'integer',
    ];

    // ── Scopes ────────────────────────────────────────────

    /**
     * Ordered active slides ready for the hero carousel.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // ── Accessors ─────────────────────────────────────────

    /**
     * Full public URL for the slide image.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return Storage::url($this->image_path);
        }

        // Graceful fallback to the original banner in public/images
        return asset('images/01-banner-sji-escuela.webp');
    }

    /**
     * Whether button 1 should be rendered.
     */
    public function getHasBtn1Attribute(): bool
    {
        return ! empty($this->btn1_label) && ! empty($this->btn1_url);
    }

    /**
     * Whether button 2 should be rendered.
     */
    public function getHasBtn2Attribute(): bool
    {
        return ! empty($this->btn2_label) && ! empty($this->btn2_url);
    }
}
