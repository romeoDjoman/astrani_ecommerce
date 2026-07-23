<?php
$dir = __DIR__ . '/app/Filament/Pages';
$files = glob($dir . '/Manage*.php');
foreach($files as $file) {
    $content = file_get_contents($file);
    
    // Check and add InteractsWithForms import
    if (strpos($content, 'use Filament\Forms\Concerns\InteractsWithForms;') === false) {
        $content = str_replace('use Filament\Pages\Page;', "use Filament\Pages\Page;\nuse Filament\Forms\Concerns\InteractsWithForms;", $content);
    }

    // Check and add HasForms import
    if (strpos($content, 'use Filament\Forms\Contracts\HasForms;') === false) {
        $content = str_replace('use Filament\Pages\Page;', "use Filament\Pages\Page;\nuse Filament\Forms\Contracts\HasForms;", $content);
    }
    
    // Check and add HasActiveLocaleSwitcher import
    if (strpos($content, 'use Filament\Resources\Concerns\HasActiveLocaleSwitcher;') === false) {
        $content = str_replace('use Filament\Pages\Page;', "use Filament\Pages\Page;\nuse Filament\Resources\Concerns\HasActiveLocaleSwitcher;", $content);
    }

    file_put_contents($file, $content);
    echo "Fixed missing imports in: " . basename($file) . "\n";
}
