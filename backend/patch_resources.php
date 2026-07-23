<?php

$resources = ['Article', 'Page', 'Promotion'];
$pages = ['List', 'Create', 'Edit'];

foreach ($resources as $res) {
    // 1. Update Resource
    $path = __DIR__ . "/app/Filament/Resources/{$res}Resource.php";
    if (file_exists($path)) {
        $content = file_get_contents($path);
        if (strpos($content, 'use Translatable;') === false) {
            $content = str_replace(
                "use Filament\Resources\Resource;",
                "use Filament\Resources\Resource;\nuse Filament\Resources\Concerns\Translatable;",
                $content
            );
            $content = preg_replace(
                "/class {$res}Resource extends Resource\n{/",
                "class {$res}Resource extends Resource\n{\n    use Translatable;\n",
                $content
            );
            file_put_contents($path, $content);
            echo "Patched $path\n";
        }
    }

    // 2. Update Pages
    foreach ($pages as $page) {
        $pluralRes = $res . 's'; // simple plural
        $pageName = $page . $pluralRes;
        if ($page === 'List') $pageName = "List" . $pluralRes;
        if ($page === 'Create') $pageName = "Create{$res}";
        if ($page === 'Edit') $pageName = "Edit{$res}";

        $path = __DIR__ . "/app/Filament/Resources/{$res}Resource/Pages/{$pageName}.php";
        if (file_exists($path)) {
            $content = file_get_contents($path);
            $trait = "{$page}Records\Concerns\Translatable";
            if ($page === 'Create' || $page === 'Edit') {
                $trait = "{$page}Record\Concerns\Translatable";
            }
            
            if (strpos($content, $trait) === false) {
                $baseClass = "{$page}Record";
                if ($page === 'List') $baseClass = "ListRecords";

                // Add trait
                $content = preg_replace(
                    "/class {$pageName} extends {$baseClass}\n{/",
                    "class {$pageName} extends {$baseClass}\n{\n    use \\Filament\\Resources\\Pages\\{$trait};\n",
                    $content
                );

                // Add LocaleSwitcher to existing getHeaderActions or create it
                if (strpos($content, 'protected function getHeaderActions(): array') !== false) {
                    $content = preg_replace(
                        "/protected function getHeaderActions\(\): array\n\s*{\n\s*return \[/",
                        "protected function getHeaderActions(): array\n    {\n        return [\n            \\Filament\\Actions\\LocaleSwitcher::make(),",
                        $content
                    );
                } else {
                    $content = preg_replace(
                        "/use \\\\Filament\\\\Resources\\\\Pages\\\\{$trait};\n/",
                        "use \\Filament\\Resources\\Pages\\{$trait};\n\n    protected function getHeaderActions(): array\n    {\n        return [\n            \\Filament\\Actions\\LocaleSwitcher::make(),\n        ];\n    }\n",
                        $content
                    );
                }
                
                file_put_contents($path, $content);
                echo "Patched $path\n";
            }
        }
    }
}
echo "Done patching resources.\n";
