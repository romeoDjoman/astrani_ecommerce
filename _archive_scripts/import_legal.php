<?php

$files = [
    'mentions-legales' => [
        'file' => '/home/astranig/docs_legal/mentions-legales.txt',
        'title' => 'Mentions Légales',
    ],
    'cgv' => [
        'file' => '/home/astranig/docs_legal/cgv.txt',
        'title' => 'Conditions Générales de Vente',
    ],
    'cookies' => [
        'file' => '/home/astranig/docs_legal/cookies.txt',
        'title' => 'Politique des Cookies',
    ],
    'politique-confidentialite' => [
        'file' => '/home/astranig/docs_legal/politique.txt',
        'title' => 'Politique de Confidentialité',
    ],
];

function formatTextToHtml(string $text, string $mainTitle): string
{
    $lines = explode("\n", $text);
    $html = '';
    $inList = false;
    $firstLine = true;

    foreach ($lines as $line) {
        $trimmed = trim($line);

        // Skip empty lines — close list if open
        if (empty($trimmed)) {
            if ($inList) {
                $html .= "</ul>\n";
                $inList = false;
            }
            continue;
        }

        // Skip the document main title (first non-empty line usually)
        if ($firstLine) {
            $firstLine = false;
            // If it matches the main title exactly, skip it
            if (mb_strtolower($trimmed) === mb_strtolower($mainTitle) 
                || mb_stripos($trimmed, 'Conditions générales de vente') === 0
                || mb_stripos($trimmed, 'Mentions légales') === 0
                || mb_stripos($trimmed, 'Politique') === 0
                || mb_stripos($trimmed, 'Cookie') === 0) {
                continue;
            }
        }

        if ($inList) {
            $html .= "</ul>\n";
            $inList = false;
        }

        // BULLET POINT — lines starting with • or -
        if (preg_match('/^[•\-]\s+(.+)$/u', $trimmed, $m)) {
            if (!$inList) {
                $html .= "<ul>\n";
                $inList = true;
            }
            $html .= "<li>" . htmlspecialchars($m[1], ENT_QUOTES) . "</li>\n";
            continue;
        }

        // MAIN SECTION — "PRÉAMBULE", "ARTICLE X", all-caps section titles
        if (preg_match('/^[A-ZÀÉÈÊÙÛÎÏÔŒÆ][A-ZÀÉÈÊÙÛÎÏÔŒÆ\s\-\']{4,}$/', $trimmed)
            && !preg_match('/^\d/', $trimmed)
        ) {
            $html .= '<h2 class="section-title">' . htmlspecialchars($trimmed, ENT_QUOTES) . "</h2>\n";
            continue;
        }

        // NUMBERED MAIN SECTION — "1. OBJET", "2. GÉNÉRALITÉS"
        if (preg_match('/^(\d+)\.\s+(.+)$/u', $trimmed, $m)) {
            $html .= '<h2 class="section-title"><span class="section-number">' . $m[1] . '</span>' . htmlspecialchars($m[2], ENT_QUOTES) . "</h2>\n";
            continue;
        }

        // NUMBERED SUB-SECTION — "2.1 Titre", "3.4 Promotions"
        if (preg_match('/^(\d+\.\d+\.?)\s+(.+)$/u', $trimmed, $m)) {
            $html .= '<h3 class="subsection-title"><span class="subsection-number">' . $m[1] . '</span>' . htmlspecialchars($m[2], ENT_QUOTES) . "</h3>\n";
            continue;
        }

        // REGULAR PARAGRAPH
        // Bold the part before a colon if it's a short label (e.g. "DENOMINATION SOCIALE :")
        $para = htmlspecialchars($trimmed, ENT_QUOTES);
        $para = preg_replace('/^([^:]{2,50})\s*:\s*/u', '<strong>$1</strong> : ', $para);

        $html .= "<p>" . $para . "</p>\n";
    }

    if ($inList) {
        $html .= "</ul>\n";
    }

    return $html;
}

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Page;

foreach ($files as $slug => $config) {
    $path = str_starts_with($config['file'], '/') ? $config['file'] : __DIR__ . '/../' . $config['file'];
    if (!file_exists($path)) {
        echo "File not found: $path\n";
        continue;
    }

    $text = file_get_contents($path);
    $html = formatTextToHtml($text, $config['title']);

    $contentArray = [
        [
            'type' => 'rich_text',
            'data' => [
                'title' => $config['title'],
                'content' => $html,
            ],
        ],
    ];

    $page = Page::firstOrNew(['slug' => $slug]);
    $page->setTranslation('title', 'fr', $config['title']);
    $page->setTranslation('content', 'fr', $contentArray);
    $page->is_published = true;
    $page->save();

    echo "✅ Imported: $slug\n";
}

echo "\nAll done!\n";
