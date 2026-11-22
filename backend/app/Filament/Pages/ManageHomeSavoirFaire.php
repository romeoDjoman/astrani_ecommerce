<?php

namespace App\Filament\Pages;

use App\Models\HomeSavoirFaireSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Resources\Concerns\HasActiveLocaleSwitcher;
use Filament\Actions\LocaleSwitcher;
use Filament\Forms\Contracts\HasForms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Cache;

class ManageHomeSavoirFaire extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Savoir-Faire (Accueil)';
    protected static ?string $title = 'Gestion de la section Savoir-Faire (Page d\'accueil)';
    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.manage-hero';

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
        $settings = HomeSavoirFaireSetting::first();
        $locale = $this->activeLocale ?: 'fr';
        
        $translatedData = [];
        if ($settings) {
            $translatedData = $settings->getTranslation('data', $locale, false) ?: [];
            if (empty($translatedData['image_url']) && $locale !== 'fr') {
                $frData = $settings->getTranslation('data', 'fr', false) ?: [];
                $translatedData['image_url'] = $frData['image_url'] ?? null;
            }
        }

        if (empty($translatedData)) {
            $translatedData = [
                'subtitle' => $locale === 'en' ? 'OUR CRAFTSMANSHIP' : 'L\'ARTISANAT',
                'title' => $locale === 'en' ? 'A Unique <em class="text-accent">Know-How</em>' : 'Un <em class="text-accent">Savoir-Faire</em> Unique',
                'description' => $locale === 'en' 
                    ? 'Each pair is a work of art crafted with passion, blending ancestral African traditions and modern techniques for exceptional precision.'
                    : 'Chaque pièce est une œuvre d\'art façonnée avec passion, mariant traditions ancestrales africaines et techniques modernes pour un rendu d\'une précision exceptionnelle.',
                'cta_label' => $locale === 'en' ? 'DISCOVER OUR STORY' : 'DÉCOUVRIR NOTRE HISTOIRE',
                'cta_url' => '/la-marque',
                'image_url' => 'savoir-faire/craft-home.jpg',
            ];
        }

        $this->form->fill($translatedData);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Image d\'illustration du Savoir-Faire')
                    ->description('Cette image grand format met en valeur l\'artisanat, le cuir noble ou les ateliers de confection d\'ASTRANI sur la page d\'accueil.')
                    ->schema([
                        FileUpload::make('image_url')
                            ->label('Image de la section')
                            ->helperText('Format recommandé : JPG / PNG / WebP haute résolution (ratio 4:5 ou portrait recommandé)')
                            ->directory('savoir-faire')
                            ->image()
                            ->imageEditor()
                            ->required(),
                    ]),

                Section::make('Textes et Action')
                    ->schema([
                        TextInput::make('subtitle')
                            ->label('Sur-titre (ex: L\'ARTISANAT)')
                            ->required(),
                        TextInput::make('title')
                            ->label('Titre principal')
                            ->helperText('Vous pouvez utiliser <em class="text-accent">mot</em> pour des accents dorés/cuivrés.')
                            ->required(),
                        Textarea::make('description')
                            ->label('Description narrative')
                            ->rows(4)
                            ->required(),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('cta_label')
                                    ->label('Texte du bouton d\'action')
                                    ->required(),
                                TextInput::make('cta_url')
                                    ->label('URL du bouton d\'action')
                                    ->default('/la-marque')
                                    ->required(),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Enregistrer')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $settings = HomeSavoirFaireSetting::first() ?? new HomeSavoirFaireSetting();
        $formData = $this->form->getState();
        $locale = $this->activeLocale ?: 'fr';

        $settings->setTranslation('data', $locale, $formData);
        
        // Also sync image_url to other locale if it doesn't have an image
        $otherLocale = $locale === 'fr' ? 'en' : 'fr';
        $otherData = $settings->getTranslation('data', $otherLocale, false) ?: [];
        if (empty($otherData['image_url']) && !empty($formData['image_url'])) {
            $otherData['image_url'] = $formData['image_url'];
            $settings->setTranslation('data', $otherLocale, $otherData);
        }

        $settings->save();

        Cache::forget('site_home_savoir_faire_fr');
        Cache::forget('site_home_savoir_faire_en');
        Cache::forget('site_home_savoir_faire');

        Notification::make()
            ->title('Section Savoir-Faire sauvegardée avec succès')
            ->success()
            ->send();
    }

    public function getTranslatableLocales(): array
    {
        return filament('spatie-laravel-translatable')->getDefaultLocales();
    }
}
