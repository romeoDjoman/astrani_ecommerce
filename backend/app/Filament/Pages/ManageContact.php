<?php

namespace App\Filament\Pages;

use App\Models\ContactSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Resources\Concerns\HasActiveLocaleSwitcher;
use Filament\Actions\LocaleSwitcher;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Cache;

class ManageContact extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }


    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Page Contact';
    protected static ?string $title = 'Gérer la page Contact';
    protected static ?int $navigationSort = 6;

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
        $settings = ContactSetting::first() ?? new ContactSetting();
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
                Tabs::make('Tabs')
                    ->tabs([
                        Tabs\Tab::make('En-tête')
                            ->icon('heroicon-o-bars-3-bottom-left')
                            ->schema([
                                Section::make('Titres de la page')
                                    ->description('Gérez les titres affichés tout en haut de la page Contact.')
                                    ->schema([
                                        TextInput::make('header_data.subtitle')
                                            ->label('Sous-titre (Sur-titre)')
                                            ->required(),
                                        TextInput::make('header_data.title_start')
                                            ->label('Début du titre')
                                            ->required(),
                                        TextInput::make('header_data.title_italic')
                                            ->label('Fin du titre (en italique)')
                                            ->required(),
                                    ])->columns(2),
                            ]),

                        Tabs\Tab::make('Formulaire')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make('Libellés du formulaire')
                                    ->description('Modifiez les textes affichés sur le formulaire de contact.')
                                    ->schema([
                                        TextInput::make('form_data.title')
                                            ->label('Titre du bloc formulaire')
                                            ->required()
                                            ->columnSpanFull(),
                                        TextInput::make('form_data.name_label')
                                            ->label('Label Nom')
                                            ->required(),
                                        TextInput::make('form_data.email_label')
                                            ->label('Label Email')
                                            ->required(),
                                        TextInput::make('form_data.subject_label')
                                            ->label('Label Sujet')
                                            ->required(),
                                        TextInput::make('form_data.message_label')
                                            ->label('Label Message')
                                            ->required(),
                                        TextInput::make('form_data.button_text')
                                            ->label('Texte du bouton')
                                            ->required(),
                                    ])->columns(2),
                            ]),

                        Tabs\Tab::make('Coordonnées')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                Section::make('Informations de contact')
                                    ->description('Les informations affichées à côté du formulaire.')
                                    ->schema([
                                        Textarea::make('contact_details.description')
                                            ->label('Texte d\'introduction')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        TextInput::make('contact_details.phone_title')
                                            ->label('Titre Téléphone')
                                            ->required(),
                                        TextInput::make('contact_details.phone_number')
                                            ->label('Numéro')
                                            ->required(),
                                        TextInput::make('contact_details.email_title')
                                            ->label('Titre Email')
                                            ->required(),
                                        TextInput::make('contact_details.email_address')
                                            ->label('Adresse Email')
                                            ->email()
                                            ->required(),
                                        TextInput::make('contact_details.address_title')
                                            ->label('Titre Adresse')
                                            ->required(),
                                        Textarea::make('contact_details.address_text')
                                            ->label('Adresse physique')
                                            ->rows(2)
                                            ->required(),
                                    ])->columns(2),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

        public function submit(): void
    {
        $settings = ContactSetting::first() ?? new ContactSetting();
        $state = $this->form->getState();
        foreach ($settings->getTranslatableAttributes() as $attr) {
            if (array_key_exists($attr, $state)) {
                $settings->setTranslation($attr, ($this->activeLocale ?: 'fr'), $state[$attr]);
                unset($state[$attr]);
            }
        }
        $settings->fill($state);
        $settings->save();

        Cache::forget('site_contact_fr');
        Cache::forget('site_contact_en');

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

