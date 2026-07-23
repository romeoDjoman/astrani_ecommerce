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
        Schema::create('currency_rates', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // ex: FCFA, EUR, USD
            $table->decimal('rate', 15, 6); // ex: 0.0015
            $table->string('symbol'); // ex: €, $
            $table->timestamps();
        });

        // Insertion des valeurs par défaut
        DB::table('currency_rates')->insert([
            ['code' => 'FCFA', 'rate' => 1.000000, 'symbol' => 'FCFA', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'EUR', 'rate' => 0.001500, 'symbol' => '€', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'USD', 'rate' => 0.001600, 'symbol' => '$', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_rates');
    }
};
