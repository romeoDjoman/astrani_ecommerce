<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First migrate data for any missed articles
        $articles = DB::table('articles')->whereNull('categorie_id')->whereNotNull('categorie_nom')->get();
        foreach ($articles as $article) {
            $cat = DB::table('categorie')->where('categorie', $article->categorie_nom)->first();
            if ($cat) {
                DB::table('articles')->where('id', $article->id)->update(['categorie_id' => $cat->id]);
            }
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('categorie_nom');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('categorie_nom')->nullable()->after('poids');
        });

        // Restore data
        $articles = DB::table('articles')->whereNotNull('categorie_id')->get();
        foreach ($articles as $article) {
            $cat = DB::table('categorie')->where('id', $article->categorie_id)->first();
            if ($cat) {
                DB::table('articles')->where('id', $article->id)->update(['categorie_nom' => $cat->categorie]);
            }
        }
    }
};
