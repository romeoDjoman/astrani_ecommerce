<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(false);
            $table->string('badge_text')->nullable();
            $table->string('title')->nullable();
            $table->string('button_label')->nullable();
            $table->string('button_url')->nullable();
            $table->string('background_color')->default('#2b1a13'); // default dark espresso/brown
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_settings');
    }
};
