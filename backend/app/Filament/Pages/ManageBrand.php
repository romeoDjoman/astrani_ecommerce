<?php

namespace App\Filament\Pages;

use App\Models\BrandSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Resources\Concerns\HasActiveLocaleSwitcher;
use Filament\Actions\LocaleSwitcher;
use Filament\Notifications\Notification;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Support\Facades\Cache;

class ManageBrand extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Page Savoir-Faire & Maison';
    protected static ?string $title = 'Gestion de la Page Savoir-Faire & La Maison (/la-marque)';
    protected static ?int $navigationSort = 4;

    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    protected function getHeaderActions(): array
    {
        return [
            LocaleSwitcher::make(),
        ];
    }

    public function updatedActiveLocale(): void
    {
        $this->mount();
    }

    public function mount(): void
    {
        $settings = BrandSetting::first() ?? new BrandSetting();
        $locale = $this->activeLocale ?: 'fr';
        $blocks = $settings->getTranslation('content_blocks', $locale, false) ?: [];
        
        // Fallback images from FR if viewing in EN and EN image is null
        if ($locale !== 'fr' && is_array($blocks)) {
            $frBlocks = $settings->getTranslation('content_blocks', 'fr', false) ?: [];
            foreach ($blocks as $i => &$block) {
                if (empty($block['data']['image_url']) && !empty($frBlocks[$i]['data']['image_url'])) {
                    $block['data']['image_url'] = $frBlocks[$i]['data']['image_url'];
                }
            }
        }

        $this->form->fill(['content_blocks' => $blocks]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Repeater::make('content_blocks')
                    ->label('Sections et blocs de contenu')
                    ->schema([
                        Select::make('type')
                            ->label('Type de section')
                            ->options([
                                'hero' => 'En-tête Hero (Image Plein Écran)',
                                'text_image' => 'Section Texte & Image d\'artisanat',
                                'values' => 'Section Nos Valeurs (Cartes d\'engagement)',
                            ])
                            ->required()
                            ->reactive(),
                            
                        Forms\Components\Group::make()
                            ->schema([
                                TextInput::make('data.subtitle')->label('Sur-titre (ex: La Maison)'),
                                RichEditor::make('data.title')->label('Grand Titre')->required(),
                                FileUpload::make('data.image_url')
                                    ->label('Image de fond (Hero couverture)')
                                    ->helperText('Photo plein écran d\'artisanat ou de souliers')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('brand'),
                            ])
                            ->visible(fn (\Filament\Forms\Get $get) => $get('type') === 'hero'),
                            
                        Forms\Components\Group::make()
                            ->schema([
                                Select::make('data.image_position')
                                    ->label('Position de l\'image')
                                    ->options([
                                        'left' => 'Image à gauche / Texte à droite',
                                        'right' => 'Texte à gauche / Image à droite',
                                    ])
                                    ->default('right')
                                    ->required(),
                                TextInput::make('data.subtitle')->label('Sur-titre (ex: Notre Philosophie, Notre Histoire...)'),
                                RichEditor::make('data.title')->label('Titre')->required(),
                                RichEditor::make('data.content')->label('Texte descriptif')->required(),
                                TextInput::make('data.quote')->label('Citation marquante (Optionnel)'),
                                FileUpload::make('data.image_url')
                                    ->label('Image d\'illustration de la section')
                                    ->helperText('Photo du geste artisanal, cuir ou création')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('brand'),
                            ])
                            ->visible(fn (\Filament\Forms\Get $get) => $get('type') === 'text_image'),
                            
                        Forms\Components\Group::make()
                            ->schema([
                                Repeater::make('data.items')
                                    ->label('Cartes de valeurs et savoir-faire')
                                    ->schema([
                                        Textarea::make('text')->required()->label('Texte de la valeur / engagement'),
                                    ])
                                    ->defaultItems(3)
                            ])
                            ->visible(fn (\Filament\Forms\Get $get) => $get('type') === 'values'),
                    ])
                    ->collapsible()
                    ->itemLabel(function (array $state): ?string {
                        $type = $state['type'] ?? '';
                        $title = strip_tags($state['data']['title'] ?? '');
                        $sub = $state['data']['subtitle'] ?? '';
                        if ($type === 'hero') return "Hero : " . ($title ?: 'En-tête');
                        if ($type === 'text_image') return "Section : " . ($sub ? "$sub - $title" : ($title ?: 'Texte & Image'));
                        if ($type === 'values') return "Section : Nos Valeurs";
                        return $type;
                    })
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $settings = BrandSetting::first() ?? new BrandSetting();
        $state = $this->form->getState();
        $locale = $this->activeLocale ?: 'fr';

        $contentBlocks = $state['content_blocks'] ?? [];

        $settings->setTranslation('content_blocks', $locale, $contentBlocks);

        // Also ensure images are shared to other locale if that locale has no image specified
        $otherLocale = $locale === 'fr' ? 'en' : 'fr';
        $otherBlocks = $settings->getTranslation('content_blocks', $otherLocale, false) ?: [];
        
        if (is_array($otherBlocks) && is_array($contentBlocks)) {
            foreach ($contentBlocks as $i => $block) {
                if (!empty($block['data']['image_url']) && isset($otherBlocks[$i]['data']) && empty($otherBlocks[$i]['data']['image_url'])) {
                    $otherBlocks[$i]['data']['image_url'] = $block['data']['image_url'];
                }
            }
            $settings->setTranslation('content_blocks', $otherLocale, $otherBlocks);
        }

        $settings->save();

        Cache::forget('site_brand_settings_fr');
        Cache::forget('site_brand_settings_en');
        Cache::forget('site_brand_settings');

        Notification::make()
            ->title('Page Savoir-Faire & Maison sauvegardée avec succès')
            ->success()
            ->send();
    }

    public function getTranslatableLocales(): array
    {
        return filament('spatie-laravel-translatable')->getDefaultLocales();
    }
}
