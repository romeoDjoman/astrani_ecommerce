<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class FormatPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = Page::all();

        foreach ($pages as $page) {
            $content = $page->content;

            // Strip any existing HTML to avoid double-encoding
            $content = strip_tags($content);
            $content = str_replace("\r\n", "\n", $content);
            $lines = explode("\n", $content);
            
            $formattedHtml = '';
            $inList = false;

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                // Close list if we are in one and the line doesn't start with a bullet
                $isBullet = preg_match('/^[•\-\*]\s*(.+)$/u', $line, $matches);
                if (!$isBullet && $inList) {
                    $formattedHtml .= "</ul>\n";
                    $inList = false;
                }

                if ($isBullet) {
                    if (!$inList) {
                        $formattedHtml .= "<ul>\n";
                        $inList = true;
                    }
                    $formattedHtml .= "<li>" . trim($matches[1]) . "</li>\n";
                } 
                // Detect sub-headings: e.g. "1.1.", "10.2."
                elseif (preg_match('/^(\d+\.\d+\.?)\s+(.+)$/u', $line)) {
                    $formattedHtml .= "<h3>" . $line . "</h3>\n";
                }
                // Detect main headings: e.g. "1. ", "ARTICLE 1", "I. "
                elseif (preg_match('/^(\d+[\.\)]\s+)(.+)$/u', $line) || preg_match('/^ARTICLE\s+\d+/i', $line) || preg_match('/^([IVX]+\.)\s+(.+)$/u', $line)) {
                    $formattedHtml .= "<h2>" . $line . "</h2>\n";
                }
                else {
                    // Regular paragraph
                    // Bold text before a colon, if the text is short
                    // E.g. "DENOMINATION SOCIALE :" -> "<strong>DENOMINATION SOCIALE</strong> :"
                    $line = preg_replace('/^([^:]{2,60})\s*:/u', '<strong>$1</strong> :', $line);
                    $formattedHtml .= "<p>" . $line . "</p>\n";
                }
            }
            if ($inList) {
                $formattedHtml .= "</ul>\n";
            }

            $page->update(['content' => $formattedHtml]);
        }
    }
}
