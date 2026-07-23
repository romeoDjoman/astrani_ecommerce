<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->json('perks_data')->nullable();
        });

        Schema::table('articles_pictures', function (Blueprint $table) {
            $table->string('color_tag')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('perks_data');
        });

        Schema::table('articles_pictures', function (Blueprint $table) {
            $table->dropColumn('color_tag');
        });
    }
};
