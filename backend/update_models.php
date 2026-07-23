<?php
$models = [
    'Article' => "['nom', 'description']",
    'Page' => "['title', 'content']",
    'BrandSetting' => "['content_blocks']",
    'ContactSetting' => "['header_data', 'form_data', 'contact_details']",
    'FooterSetting' => "['brand_description', 'columns_data', 'social_links', 'bottom_links', 'copyright_text']",
    'HeroSetting' => "['slides_data']",
    'HomeCollectionSetting' => "['description']",
    'MarqueeSetting' => "['phrases']",
    'PartnerSetting' => "['homepage_title', 'partners_list', 'page_title', 'page_content']",
    'PromoSetting' => "['badge_text', 'title', 'button_label']",
    'ReassuranceSetting' => "['features_data']",
    'Promotion' => "['title', 'description']",
];

foreach ($models as $model => $fields) {
    $path = __DIR__ . '/app/Models/' . $model . '.php';
    if (!file_exists($path)) {
        echo "Missing $path\n";
        continue;
    }
    $content = file_get_contents($path);
    if (strpos($content, 'HasTranslations') === false) {
        $content = str_replace('use Illuminate\Database\Eloquent\Model;', "use Illuminate\Database\Eloquent\Model;\nuse Spatie\Translatable\HasTranslations;", $content);
        $content = preg_replace('/class\s+'.$model.'\s+extends\s+Model\s*(\n)?{/', "class $model extends Model\n{\n    use HasTranslations;\n\n    public \$translatable = $fields;\n", $content);
        file_put_contents($path, $content);
    }
}
echo "Done.\n";
