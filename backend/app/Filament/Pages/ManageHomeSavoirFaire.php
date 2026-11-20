<?php

namespace App\Filament\Pages;

use App\Models\HomeSavoirFaireSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Resources\Concerns\HasActiveLocaleSwitcher;
use Filament\Actions\LocaleSwitcher;
use Filament\Forms\Contracts\HasForms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ManageHomeSavoirFaire extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Savoir Faire';
    protected static ?string $title = 'Gestion de la section Savoir Faire';

    protected static string $view = 'filament.pages.manage-hero'; // We can reuse the view since it just renders the form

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
        $settings = HomeSavoirFaireSetting::first() ?? new HomeSavoirFaireSetting();
        $data = $settings->attributesToArray();
        foreach ($settings->getTranslatableAttributes() as $attr) {
            $data[$attr] = $settings->getTranslation($attr, ($this->activeLocale ?: 'fr'), false);
        }
        $this->form->fill($data);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('subtitle')
                    ->label('Sur-titre')
                    ->required(),
                TextInput::make('title')
                    ->label('Titre principal')
                    ->helperText('Vous pouvez utiliser du HTML comme <em class="text-accent">mot</em> pour des italiques cuivrés.')
                    ->required(),
                Textarea::make('description')
                    ->label('Description')
                    ->rows(4)
                    ->required(),
                TextInput::make('cta_label')
                    ->label('Texte du bouton d\'action')
                    ->required(),
                TextInput::make('cta_url')
                    ->label('URL du bouton d\'action')
                    ->required(),
                FileUpload::make('image_url')
                    ->label('Image')
                    ->directory('savoir-faire')
                    ->image()
                    ->required(),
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
        $state = $this->form->getState();
        foreach ($settings->getTranslatableAttributes() as $attr) {
            if (array_key_exists($attr, $state)) {
                $settings->setTranslation($attr, ($this->activeLocale ?: 'fr'), $state[$attr]);
                unset($state[$attr]);
            }
        }
        $settings->fill($state);
        $settings->save();

        Notification::make()
            ->title('Sauvegardé avec succès')
            ->success()
            ->send();
    }

    public function getTranslatableLocales(): array
    {
        return filament('spatie-laravel-translatable')->getDefaultLocales();
    }
}

