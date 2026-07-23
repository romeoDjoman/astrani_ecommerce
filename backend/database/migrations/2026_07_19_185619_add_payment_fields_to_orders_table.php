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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('exchange_rate', 10, 4)->nullable()->after('currency');
            $table->decimal('amount_paid', 10, 2)->nullable()->after('exchange_rate');
            $table->string('payment_provider')->nullable()->after('amount_paid');
            $table->string('transaction_reference')->nullable()->after('payment_provider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'exchange_rate',
                'amount_paid',
                'payment_provider',
                'transaction_reference'
            ]);
        });
    }
};
