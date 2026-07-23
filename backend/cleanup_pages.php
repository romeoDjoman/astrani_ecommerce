<?php
$pages = [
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
        $c = file_get_contents($path);
        
        // Remove the orphan else block
        $c = preg_replace('/    \} else \{\n\s+\$this->form->fill\(\);\n\s+\}\n/', "\n", $c);

        // Replace save()
        $saveReplacement = <<<PHP
    public function save(): void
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
        $c = preg_replace(
            "/public function save\(\): void\n\s*{\n.*?\n\s*}/s",
            $saveReplacement,
            $c
        );
        
        file_put_contents($path, $c);
        echo "Cleaned up $page\n";
    }
}
