<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();

            // Content
            $table->string('eyebrow', 80)->nullable();
            $table->string('title');
            $table->string('title_highlight', 120)->nullable(); // portion shown in gold <em>
            $table->text('paragraph')->nullable();

            // Image
            $table->string('image_path');
            $table->string('image_alt', 180)->default('SJI Escuela Jurídica');

            // Timing
            $table->unsignedSmallInteger('display_seconds')->default(6);

            // Buttons (two independent optional buttons)
            $table->string('btn1_label', 80)->nullable();
            $table->string('btn1_url')->nullable();
            $table->enum('btn1_style', ['gold', 'outline'])->default('gold');

            $table->string('btn2_label', 80)->nullable();
            $table->string('btn2_url')->nullable();
            $table->enum('btn2_style', ['gold', 'outline'])->default('outline');

            // Visibility toggles (per slide)
            $table->boolean('show_text_overlay')->default(true);
            $table->boolean('show_logo')->default(true);

            // Management
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
