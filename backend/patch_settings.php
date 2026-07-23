<?php

$pages = [
    'ManageBrand' => 'BrandSetting',
    'ManageContact' => 'ContactSetting',
    'ManageFooter' => 'FooterSetting',
    'ManageHero' => 'HeroSetting',
    'ManageHomeCollection' => 'HomeCollectionSetting',
    'ManageMarquee' => 'MarqueeSetting',
    'ManagePartners' => 'PartnerSetting',
    'ManagePromo' => 'PromoSetting',
    'ManageReassurance' => 'ReassuranceSetting'
];

foreach ($pages as $page => $model) {
    $path = __DIR__ . "/app/Filament/Pages/{$page}.php";
    if (file_exists($path)) {
        $content = file_get_contents($path);
        
        if (strpos($content, 'HasActiveLocaleSwitch') !== false) {
            continue; // Already patched
        }

        // Add traits
        $content = str_replace(
            "use Filament\Pages\Page;",
            "use Filament\Pages\Page;\nuse Filament\Pages\Concerns\HasActiveLocaleSwitch;\nuse Filament\Actions\LocaleSwitcher;",
            $content
        );

        $content = preg_replace(
            "/class {$page} extends Page\n{/",
            "class {$page} extends Page\n{\n    use HasActiveLocaleSwitch;\n",
            $content
        );

        // Add getHeaderActions()
        $content = preg_replace(
            "/public \?array \\\$data = \[\];/",
            "public ?array \$data = [];\n\n    protected function getHeaderActions(): array\n    {\n        return [\n            LocaleSwitcher::make(),\n        ];\n    }\n\n    public function updatedActiveLocale(): void\n    {\n        \$this->mount();\n    }",
            $content
        );

        // Replace mount()
        $mountReplacement = <<<PHP
    public function mount(): void
    {
        \$settings = {$model}::first() ?? new {$model}();
        \$data = \$settings->attributesToArray();
        foreach (\$settings->getTranslatableAttributes() as \$attr) {
            \$data[\$attr] = \$settings->getTranslation(\$attr, \$this->activeLocale, false);
        }
        \$this->form->fill(\$data);
    }
PHP;
        $content = preg_replace(
            "/public function mount\(\): void\n\s*{\n.*?\n\s*}/s",
            $mountReplacement,
            $content
        );

        // Replace submit()
        $submitReplacement = <<<PHP
    public function submit(): void
    {
        \$settings = {$model}::first() ?? new {$model}();
        \$state = \$this->form->getState();
        foreach (\$settings->getTranslatableAttributes() as \$attr) {
            if (array_key_exists(\$attr, \$state)) {
                \$settings->setTranslation(\$attr, \$this->activeLocale, \$state[\$attr]);
                unset(\$state[\$attr]);
            }
        }
        \$settings->fill(\$state);
        \$settings->save();

        Notification::make()
            ->title('Sauvegardé avec succès')
            ->success()
            ->send();
    }
PHP;
        $content = preg_replace(
            "/public function submit\(\): void\n\s*{\n.*?\n\s*}/s",
            $submitReplacement,
            $content
        );

        file_put_contents($path, $content);
        echo "Patched $page\n";
    }
}
echo "Done patching settings.\n";
