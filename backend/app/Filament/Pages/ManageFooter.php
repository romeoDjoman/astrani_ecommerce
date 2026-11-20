<?php

namespace App\Filament\Pages;

use App\Models\FooterSetting;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Resources\Concerns\HasActiveLocaleSwitcher;
use Filament\Actions\LocaleSwitcher;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ManageFooter extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }


    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Footer';
    protected static ?string $title = 'Gestion du Footer';

    protected static string $view = 'filament.pages.manage-footer';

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
        $settings = FooterSetting::first() ?? new FooterSetting();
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
                Textarea::make('brand_description')
                    ->label('Description de la marque')
                    ->rows(3)
                    ->required(),
                TextInput::make('copyright_text')
                    ->label('Texte de copyright')
                    ->required(),
                
                Repeater::make('columns_data')
                    ->label('Colonnes de liens')
                    ->schema([
                        TextInput::make('title')->label('Titre de la colonne')->required(),
                        Repeater::make('links')
                            ->label('Liens de la colonne')
                            ->schema([
                                TextInput::make('label')->label('Libellé')->required(),
                                TextInput::make('url')->label('URL / Ancre')->required(),
                            ])
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),

                Repeater::make('social_links')
                    ->label('Réseaux sociaux')
                    ->schema([
                        TextInput::make('platform')->label('Plateforme (ex: Linkedin)')->required(),
                        TextInput::make('url')->label('URL')->required(),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['platform'] ?? null),

                Repeater::make('bottom_links')
                    ->label('Liens légaux (Bas de page)')
                    ->schema([
                        TextInput::make('label')->label('Libellé')->required(),
                        TextInput::make('url')->label('URL')->required(),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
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
        $settings = FooterSetting::first() ?? new FooterSetting();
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

