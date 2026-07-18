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
            $table->integer('categorie_id')->nullable();
            $table->integer('sous_categorie_id')->nullable();
            
            $table->foreign('categorie_id')->references('id')->on('categorie')->onDelete('set null');
            $table->foreign('sous_categorie_id')->references('id')->on('sous_categorie')->onDelete('set null');
            
            if (Schema::hasColumn('articles', 'navigation_categories')) {
                $table->dropColumn('navigation_categories');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['categorie_id']);
            $table->dropForeign(['sous_categorie_id']);
            
            $table->dropColumn(['categorie_id', 'sous_categorie_id']);
            
            $table->json('navigation_categories')->nullable();
        });
    }
};
