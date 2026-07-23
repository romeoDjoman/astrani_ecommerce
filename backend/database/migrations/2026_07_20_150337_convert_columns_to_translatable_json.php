<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'articles' => ['nom', 'description'],
            'pages' => ['title', 'content'],
            'brand_settings' => ['content_blocks'],
            'contact_settings' => ['header_data', 'form_data', 'contact_details'],
            'footer_settings' => ['brand_description', 'columns_data', 'social_links', 'bottom_links', 'copyright_text'],
            'hero_settings' => ['slides_data'],
            'home_collection_settings' => ['description'],
            'marquee_settings' => ['phrases'],
            'partner_settings' => ['homepage_title', 'partners_list', 'page_title', 'page_content'],
            'promo_settings' => ['badge_text', 'title', 'button_label'],
            'reassurance_settings' => ['features_data'],
            'promotions' => ['title', 'description'],
        ];

        foreach ($tables as $tableName => $columns) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($columns) {
                    foreach ($columns as $column) {
                        $table->longText($column)->nullable()->change();
                    }
                });

                $rows = DB::table($tableName)->get();
                foreach ($rows as $row) {
                    $updateData = [];
                    foreach ($columns as $column) {
                        $value = $row->$column;
                        if ($value === null) {
                            $updateData[$column] = json_encode(['fr' => null]);
                            continue;
                        }

                        // Check if it's already in {"fr": format
                        $decoded = json_decode($value, true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded['fr'])) {
                            continue;
                        }

                        // Check if it's a JSON array/object (from Filament Repeaters/Builder)
                        if (json_last_error() === JSON_ERROR_NONE && (is_array($decoded) || is_object($decoded))) {
                            $updateData[$column] = json_encode(['fr' => $decoded], JSON_UNESCAPED_UNICODE);
                        } else {
                            // Plain string
                            $updateData[$column] = json_encode(['fr' => $value], JSON_UNESCAPED_UNICODE);
                        }
                    }

                    if (!empty($updateData)) {
                        DB::table($tableName)->where('id', $row->id)->update($updateData);
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'articles' => ['nom', 'description'],
            'pages' => ['title', 'content'],
            'brand_settings' => ['content_blocks'],
            'contact_settings' => ['header_data', 'form_data', 'contact_details'],
            'footer_settings' => ['brand_description', 'columns_data', 'social_links', 'bottom_links', 'copyright_text'],
            'hero_settings' => ['slides_data'],
            'home_collection_settings' => ['description'],
            'marquee_settings' => ['phrases'],
            'partner_settings' => ['homepage_title', 'partners_list', 'page_title', 'page_content'],
            'promo_settings' => ['badge_text', 'title', 'button_label'],
            'reassurance_settings' => ['features_data'],
            'promotions' => ['title', 'description'],
        ];

        foreach ($tables as $tableName => $columns) {
            if (Schema::hasTable($tableName)) {
                $rows = DB::table($tableName)->get();
                foreach ($rows as $row) {
                    $updateData = [];
                    foreach ($columns as $column) {
                        $value = $row->$column;
                        $decoded = json_decode($value, true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded['fr'])) {
                            $original = $decoded['fr'];
                            if (is_array($original) || is_object($original)) {
                                $updateData[$column] = json_encode($original, JSON_UNESCAPED_UNICODE);
                            } else {
                                $updateData[$column] = $original;
                            }
                        }
                    }
                    if (!empty($updateData)) {
                        DB::table($tableName)->where('id', $row->id)->update($updateData);
                    }
                }
            }
        }
    }
};
