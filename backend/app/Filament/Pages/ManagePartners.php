<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Resources\Concerns\HasActiveLocaleSwitcher;
use Filament\Actions\LocaleSwitcher;
use App\Models\PartnerSetting;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Form;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ManagePartners extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }


    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Partenaires';
    protected static ?string $title = 'Gestion des Partenaires';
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
        $settings = PartnerSetting::first() ?? new PartnerSetting();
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
                TextInput::make('homepage_title')
                    ->label('Titre sur la page d\'accueil')
                    ->placeholder('ex: Nos Partenaires'),
                Repeater::make('partners_list')
                    ->label('Liste des Partenaires (Logos)')
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->directory('partners')
                            ->required(),
                        TextInput::make('name')
                            ->label('Nom du partenaire')
                            ->required(),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null),
                TextInput::make('page_title')
                    ->label('Titre de la page détaillée')
                    ->placeholder('ex: L\'histoire de nos partenariats'),
                RichEditor::make('page_content')
                    ->label('Contenu de la page détaillée')
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'link',
                        'h2',
                        'h3',
                        'bulletList',
                        'orderedList',
                        'blockquote',
                        'redo',
                        'undo',
                    ])
                    ->required(),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('submit')
                ->label('Enregistrer')
                ->submit('submit'),
        ];
    }

        public function submit(): void
    {
        $settings = PartnerSetting::first() ?? new PartnerSetting();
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

