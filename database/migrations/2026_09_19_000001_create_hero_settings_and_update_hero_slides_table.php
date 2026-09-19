<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Global hero banner settings table
        Schema::create('hero_settings', function (Blueprint $table) {
            $table->id();
            $table->string('banner_height', 20)->default('tall'); // compact, standard, tall, extra_tall, fullscreen, custom
            $table->unsignedSmallInteger('custom_height_px')->nullable()->default(760);
            $table->unsignedTinyInteger('overlay_opacity')->default(35); // 0 to 100 (%)
            $table->boolean('show_logo')->default(true);
            $table->string('logo_path')->nullable();
            $table->unsignedSmallInteger('logo_height_px')->default(48);
            $table->timestamps();
        });

        // Add per-slide overlay and custom logo overrides to hero_slides
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->unsignedTinyInteger('overlay_opacity')->nullable()->after('show_logo')
                ->comment('Null = inherit global setting; 0-100 = custom percentage for this slide');
            $table->string('custom_logo_path')->nullable()->after('overlay_opacity')
                ->comment('Null = inherit global/institutional logo; path = custom logo for this slide');
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropColumn(['overlay_opacity', 'custom_logo_path']);
        });

        Schema::dropIfExists('hero_settings');
    }
};
