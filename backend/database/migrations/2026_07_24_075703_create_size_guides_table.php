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
        Schema::create('size_guides', function (Blueprint $table) {
            $table->id();
            $table->integer('categorie_id')->nullable(); // Link to category
            $table->string('name'); // e.g. "Guide Chaussures Homme"
            $table->text('description')->nullable();
            $table->json('guide_data'); // Will store the matrix: [{"size": "39", "length": "24.5cm", ...}, ...]
            $table->timestamps();

            $table->foreign('categorie_id')->references('id')->on('categorie')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('size_guides');
    }
};
