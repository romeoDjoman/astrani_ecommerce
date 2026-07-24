<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'users',
            'a_propos',
            'about_valeurs',
            'address_delivery_customers',
            'admin',
            'banner',
            'currency',
            'devis',
            'marquee',
            'partenaires',
            'popup',
            'reduction',
            'reference',
            'slider',
            'static_pages',
            'tags',
        ];

        if (DB::connection()->getDriverName() !== 'sqlite') {
            foreach ($tables as $table) {
                DB::statement("ALTER TABLE `{$table}` ENGINE=InnoDB");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'users',
            'a_propos',
            'about_valeurs',
            'address_delivery_customers',
            'admin',
            'banner',
            'currency',
            'devis',
            'marquee',
            'partenaires',
            'popup',
            'reduction',
            'reference',
            'slider',
            'static_pages',
            'tags',
        ];

        if (DB::connection()->getDriverName() !== 'sqlite') {
            foreach ($tables as $table) {
                DB::statement("ALTER TABLE `{$table}` ENGINE=MyISAM");
            }
        }
    }
};
