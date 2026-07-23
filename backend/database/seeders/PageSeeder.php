<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $oldPages = DB::table('static_pages')->get();

        $slugMap = [
            'mla' => 'mentions-legales',
            'pdd' => 'politique-confidentialite',
            'ck'  => 'cookies',
            'cgv' => 'cgv',
        ];

        foreach ($oldPages as $oldPage) {
            $slug = $slugMap[$oldPage->page_key] ?? \Illuminate\Support\Str::slug($oldPage->title);

            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $oldPage->title,
                    'content' => $oldPage->content,
                    'created_at' => $oldPage->created_at,
                    'updated_at' => $oldPage->updated_at,
                ]
            );
        }
    }
}
