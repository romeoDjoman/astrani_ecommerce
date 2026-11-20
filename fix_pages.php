<?php
$files = glob('backend/app/Filament/Pages/Manage*.php');
$method = "
    public function getTranslatableLocales(): array
    {
        return filament('spatie-laravel-translatable')->getDefaultLocales();
    }
";

foreach ($files as $file) {
    $content = file_get_contents($file);
    if (strpos($content, 'getTranslatableLocales') === false) {
        $content = preg_replace('/}(?=[^}]*$)/', $method . "}\n", $content);
        file_put_contents($file, $content);
        echo "Fixed $file\n";
    }
}
