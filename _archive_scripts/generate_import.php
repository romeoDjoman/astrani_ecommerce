<?php

$files = [
    'mentions-legales' => 'documents/mentions legales.txt',
    'cgv' => 'documents/conditions generale de vent.txt',
    'cookies' => 'documents/coookies.txt',
    'politique-confidentialite' => 'documents/Politiques de confidentialités .txt',
];

$output = "<?php\n\nrequire __DIR__.'/vendor/autoload.php';\n\$app = require_once __DIR__.'/bootstrap/app.php';\n\$kernel = \$app->make(Illuminate\Contracts\Console\Kernel::class);\n\$kernel->bootstrap();\n\nuse App\Models\Page;\n\n";

foreach ($files as $slug => $path) {
    if (!file_exists($path)) {
        continue;
    }
    
    $text = file_get_contents($path);
    $lines = explode("\n", $text);
    $html = '';
    $title = '';
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) continue;
        
        if (empty($title)) {
            $title = ucfirst(strtolower($line));
            if (str_contains(strtolower($title), 'cookies')) $title = 'Politique des Cookies';
            if (str_contains(strtolower($title), 'mentions')) $title = 'Mentions Légales';
            continue;
        }

        if (preg_match('/^([A-ZÀ-Ÿ\s]+:|[A-ZÀ-Ÿ\s]{4,})$/u', $line)) {
            $html .= "<h3>" . htmlspecialchars($line) . "</h3>\n";
        }
        elseif (preg_match('/^(Article|ARTICLE)\s+\d+/i', $line)) {
            $html .= "<h2>" . htmlspecialchars($line) . "</h2>\n";
        }
        else {
            $line = preg_replace('/^([^:]{2,60})\s*:/u', '<strong>$1</strong> :', htmlspecialchars($line));
            $html .= "<p>" . $line . "</p>\n";
        }
    }

    $contentArray = [
        [
            "type" => "text_media_split",
            "data" => [
                "content" => $html,
                "image_position" => "right"
            ]
        ]
    ];
    
    $jsonContent = var_export($contentArray, true);
    $titleEscaped = addslashes($title);
    
    $output .= "\$page = Page::firstOrNew(['slug' => '$slug']);\n";
    $output .= "\$page->setTranslation('title', 'fr', '$titleEscaped');\n";
    $output .= "\$page->setTranslation('content', 'fr', $jsonContent);\n";
    $output .= "\$page->is_published = true;\n";
    $output .= "\$page->save();\n\n";
    $output .= "echo \"Imported $slug\\n\";\n\n";
}

$output .= "\$history = Page::firstOrNew(['slug' => 'notre-histoire']);\n";
$output .= "if (!\$history->exists || empty(\$history->getTranslation('content', 'fr'))) {\n";
$output .= "    \$history->setTranslation('title', 'fr', 'Notre Histoire');\n";
$output .= "    \$history->setTranslation('content', 'fr', [\n";
$output .= "        [\n";
$output .= "            'type' => 'text_media_split',\n";
$output .= "            'data' => [\n";
$output .= "                'content' => '<p>L\'histoire de notre marque est en cours de rédaction. Bientôt, vous découvrirez ici les origines de notre passion pour l\'artisanat et la création.</p>',\n";
$output .= "                'image_position' => 'right'\n";
$output .= "            ]\n";
$output .= "        ]\n";
$output .= "    ]);\n";
$output .= "    \$history->is_published = true;\n";
$output .= "    \$history->save();\n";
$output .= "    echo \"Imported notre-histoire\\n\";\n";
$output .= "}\n";

$output .= "echo \"All done!\\n\";\n";

file_put_contents('import_legal.php', $output);
echo "import_legal.php generated.\n";
