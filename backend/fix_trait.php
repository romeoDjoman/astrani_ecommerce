<?php
$pages = [
    'ManageBrand',
    'ManageContact',
    'ManageFooter',
    'ManageHero',
    'ManageHomeCollection',
    'ManageMarquee',
    'ManagePartners',
    'ManagePromo',
    'ManageReassurance'
];
foreach ($pages as $page) {
    $path = __DIR__ . "/app/Filament/Pages/{$page}.php";
    if (file_exists($path)) {
        $c = file_get_contents($path);
        $c = str_replace('Filament\Pages\Concerns\HasActiveLocaleSwitch', 'Filament\Resources\Concerns\HasActiveLocaleSwitcher', $c);
        $c = str_replace('use HasActiveLocaleSwitch;', 'use HasActiveLocaleSwitcher;', $c);
        file_put_contents($path, $c);
        echo "Fixed $page\n";
    }
}
