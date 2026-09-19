<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

class HeroSlideFactory extends Factory
{
    protected $model = HeroSlide::class;

    public function definition(): array
    {
        return [
            'eyebrow'           => $this->faker->optional()->words(3, true),
            'title'             => $this->faker->sentence(4),
            'title_highlight'   => $this->faker->optional()->words(2, true),
            'paragraph'         => $this->faker->optional()->paragraph(),
            'image_path'        => 'hero/01-banner-sji-escuela.webp',
            'image_alt'         => $this->faker->sentence(5),
            'display_seconds'   => $this->faker->numberBetween(4, 12),
            'btn1_label'        => $this->faker->optional()->words(3, true),
            'btn1_url'          => $this->faker->optional()->url(),
            'btn1_style'        => 'gold',
            'btn2_label'        => null,
            'btn2_url'          => null,
            'btn2_style'        => 'outline',
            'show_text_overlay' => true,
            'show_logo'         => true,
            'sort_order'        => $this->faker->numberBetween(0, 10),
            'is_active'         => true,
        ];
    }
}
