<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Page;

class SeedPages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:seed-pages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed pages from frontend TSX files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $frontendPath = base_path('../frontend/src/routes');
        $pages = [
            'cgv' => 'cgv.tsx',
            'cookies' => 'cookies.tsx',
            'mentions-legales' => 'mentions-legales.tsx',
            'politique-confidentialite' => 'politique-confidentialite.tsx',
        ];

        foreach ($pages as $slug => $file) {
            $path = "$frontendPath/$file";
            if (file_exists($path)) {
                $content = file_get_contents($path);
                
                // Extract title
                preg_match('/document\.title = "Astrani \| (.*?)";/', $content, $titleMatch);
                $title = $titleMatch[1] ?? ucfirst($slug);

                // Extract HTML inside <div className="prose ...">
                preg_match('/<div className="prose[^>]*>(.*?)<\/div>\s*<\/main>/s', $content, $htmlMatch);
                $html = $htmlMatch[1] ?? '<p>Content missing</p>';

                // Cleanup HTML
                $html = trim($html);
                $html = str_replace('className=', 'class=', $html);

                Page::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'title' => $title,
                        'content' => $html,
                    ]
                );
                
                $this->info("Seeded: $slug");
            } else {
                $this->error("File not found: $path");
            }
        }
    }
}
