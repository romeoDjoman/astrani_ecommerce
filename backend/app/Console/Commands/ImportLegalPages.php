<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Page;

class ImportLegalPages extends Command
{
    protected $signature = 'app:import-legal-pages';
    protected $description = 'Import legal pages from txt files in documents folder';

    public function handle()
    {
        $docPath = base_path('../documents');
        
        $files = [
            'mentions-legales' => 'mentions legales.txt',
            'cgv' => 'conditions generale de vent.txt',
            'cookies' => 'coookies.txt',
            'politique-confidentialite' => 'Politiques de confidentialités .txt',
        ];

        foreach ($files as $slug => $filename) {
            $path = "$docPath/$filename";
            if (!file_exists($path)) {
                $this->error("File not found: $path");
                continue;
            }

            $text = file_get_contents($path);
            
            // Format text into HTML paragraphs
            $lines = explode("\n", $text);
            $html = '';
            
            $title = '';
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;
                
                // If it's the very first line, use it as title and skip it
                if (empty($title)) {
                    $title = ucfirst(strtolower($line));
                    // Some basic cleanup
                    if (str_contains(strtolower($title), 'cookies')) $title = 'Politique des Cookies';
                    if (str_contains(strtolower($title), 'mentions')) $title = 'Mentions Légales';
                    continue;
                }

                // Make ALL CAPS lines into h3
                if (preg_match('/^([A-ZÀ-Ÿ\s]+:|[A-ZÀ-Ÿ\s]{4,})$/u', $line)) {
                    $html .= "<h3>" . htmlspecialchars($line) . "</h3>\n";
                }
                // Check if line starts with Article or number
                elseif (preg_match('/^(Article|ARTICLE)\s+\d+/i', $line)) {
                    $html .= "<h2>" . htmlspecialchars($line) . "</h2>\n";
                }
                else {
                    $line = preg_replace('/^([^:]{2,60})\s*:/u', '<strong>$1</strong> :', htmlspecialchars($line));
                    $html .= "<p>" . $line . "</p>\n";
                }
            }

            // Create the content block structure expected by Filament
            $contentArray = [
                [
                    "type" => "text_media_split",
                    "data" => [
                        "content" => $html,
                        "image_position" => "right"
                    ]
                ]
            ];

            // If page exists, update it, otherwise create it
            $page = Page::firstOrNew(['slug' => $slug]);
            
            // Set translations
            $page->setTranslation('title', 'fr', $title ?: ucfirst($slug));
            $page->setTranslation('content', 'fr', $contentArray);
            
            $page->is_published = true;
            $page->save();

            $this->info("Imported: $slug");
        }
        
        // Notre histoire
        $history = Page::firstOrNew(['slug' => 'notre-histoire']);
        if (!$history->exists || empty($history->getTranslation('content', 'fr'))) {
            $history->setTranslation('title', 'fr', 'Notre Histoire');
            $history->setTranslation('content', 'fr', [
                [
                    "type" => "text_media_split",
                    "data" => [
                        "content" => "<p>L'histoire de notre marque est en cours de rédaction. Bientôt, vous découvrirez ici les origines de notre passion pour l'artisanat et la création.</p>",
                        "image_position" => "right"
                    ]
                ]
            ]);
            $history->is_published = true;
            $history->save();
            $this->info("Created: notre-histoire placeholder");
        }

        $this->info('Done importing legal pages.');
    }
}
