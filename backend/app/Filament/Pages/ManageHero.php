<?php

namespace App\Filament\Pages;

use App\Models\HeroSetting;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Resources\Concerns\HasActiveLocaleSwitcher;
use Filament\Actions\LocaleSwitcher;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ManageHero extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }


    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Hero Section';
    protected static ?string $title = 'Gestion du Carousel Hero';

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
        $settings = HeroSetting::first() ?? new HeroSetting();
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
                Repeater::make('slides_data')
                    ->label('Slides')
                    ->schema([
                        Select::make('type')
                            ->label('Type de média')
                            ->options([
                                'image' => 'Image',
                                'video' => 'Vidéo',
                            ])
                            ->required()
                            ->default('image'),
                        FileUpload::make('media_url')
                            ->label('Média (Image ou Vidéo MP4)')
                            ->directory('hero')
                            ->required(),
                        TextInput::make('subtitle')
                            ->label('Sur-titre')
                            ->required(),
                        TextInput::make('title')
                            ->label('Titre principal')
                            ->helperText('Vous pouvez utiliser du HTML comme <em class="text-accent">mot</em> pour des italiques cuivrés.')
                            ->required(),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->required(),
                        TextInput::make('cta_label')
                            ->label('Label du bouton d\'action')
                            ->required(),
                        TextInput::make('cta_url')
                            ->label('URL du bouton d\'action')
                            ->required(),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['subtitle'] ?? null),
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
        $settings = HeroSetting::first() ?? new HeroSetting();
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

