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
        DB::statement('ALTER TABLE users MODIFY firstname VARCHAR(100) NULL, MODIFY lastname VARCHAR(100) NULL;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE users MODIFY firstname VARCHAR(100) NOT NULL, MODIFY lastname VARCHAR(100) NOT NULL;');
    }
};
