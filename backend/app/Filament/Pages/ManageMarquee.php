<?php

namespace App\Filament\Pages;

use App\Models\MarqueeSetting;
use Filament\Forms\Components\Repeater;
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

class ManageMarquee extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }


    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Bandeau Défilant';
    protected static ?string $title = 'Gestion du Bandeau (Marquee)';

    protected static string $view = 'filament.pages.manage-marquee';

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
        $settings = MarqueeSetting::first() ?? new MarqueeSetting();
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
                Repeater::make('phrases')
                    ->label('Phrases du bandeau')
                    ->schema([
                        TextInput::make('texte')
                            ->label('Texte')
                            ->required(),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['texte'] ?? null),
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
        $settings = MarqueeSetting::first() ?? new MarqueeSetting();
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

