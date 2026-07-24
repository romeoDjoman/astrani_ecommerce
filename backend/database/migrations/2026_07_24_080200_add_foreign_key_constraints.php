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
            try {
                $table->index('user_id');
            } catch (\Exception $e) {
                // Ignore if exists
            }

            try {
                $table->index('order_date');
            } catch (\Exception $e) {
                // Ignore if exists
            }

            try {
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            } catch (\Exception $e) {
                // Ignore if exists
            }

            try {
                $table->foreign('delivery_point_id')->references('id')->on('delivery_points')->nullOnDelete();
            } catch (\Exception $e) {
                // Ignore if exists
            }
        });

        if (Schema::hasColumn('orders', 'order_status')) {
            Schema::table('orders', function (Blueprint $table) {
                try {
                    $table->index('order_status');
                } catch (\Exception $e) {
                    // Ignore
                }
            });
        } elseif (Schema::hasColumn('orders', 'status')) {
            Schema::table('orders', function (Blueprint $table) {
                try {
                    $table->index('status');
                } catch (\Exception $e) {
                    // Ignore
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            try {
                $table->dropForeign(['user_id']);
            } catch (\Exception $e) { }

            try {
                $table->dropForeign(['delivery_point_id']);
            } catch (\Exception $e) { }

            try {
                $table->dropIndex(['user_id']);
            } catch (\Exception $e) { }

            try {
                $table->dropIndex(['order_date']);
            } catch (\Exception $e) { }
        });

        if (Schema::hasColumn('orders', 'order_status')) {
            Schema::table('orders', function (Blueprint $table) {
                try {
                    $table->dropIndex(['order_status']);
                } catch (\Exception $e) { }
            });
        } elseif (Schema::hasColumn('orders', 'status')) {
            Schema::table('orders', function (Blueprint $table) {
                try {
                    $table->dropIndex(['status']);
                } catch (\Exception $e) { }
            });
        }
    }
};
