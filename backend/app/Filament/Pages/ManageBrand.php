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
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;

class ManageBrand extends Page implements HasForms
{
    use InteractsWithForms;
    use HasActiveLocaleSwitcher {
        HasActiveLocaleSwitcher::getActiveFormsLocale insteadof InteractsWithForms;
        HasActiveLocaleSwitcher::getFilamentTranslatableContentDriver insteadof InteractsWithForms;
    }


    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'La Marque (À Propos)';
    protected static ?string $title = 'Gérer la page La Marque';
    protected static ?int $navigationSort = 7;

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
                Repeater::make('content_blocks')
                    ->label('Blocs de contenu')
                    ->schema([
                        Select::make('type')
                            ->options([
                                'hero' => 'En-tête (Hero)',
                                'text_image' => 'Texte & Image',
                                'values' => 'Valeurs (Boîtes)',
                            ])
                            ->required()
                            ->reactive(),
                            
                        Forms\Components\Group::make()
                            ->schema([
                                TextInput::make('data.subtitle')->label('Sous-titre / Sur-titre'),
                                RichEditor::make('data.title')->label('Titre (utilisez les balises HTML si besoin)')->required(),
                                FileUpload::make('data.image_url')->label('Image de fond')->image()->directory('brand'),
                            ])
                            ->visible(fn (\Filament\Forms\Get $get) => $get('type') === 'hero'),
                            
                        Forms\Components\Group::make()
                            ->schema([
                                Select::make('data.image_position')
                                    ->options([
                                        'left' => 'Gauche',
                                        'right' => 'Droite',
                                    ])
                                    ->default('right')
                                    ->required(),
                                TextInput::make('data.subtitle')->label('Sur-titre'),
                                RichEditor::make('data.title')->label('Titre')->required(),
                                RichEditor::make('data.content')->label('Contenu (Texte)')->required(),
                                TextInput::make('data.quote')->label('Citation (Optionnel)'),
                                FileUpload::make('data.image_url')->label('Image d\'illustration')->image()->directory('brand'),
                            ])
                            ->visible(fn (\Filament\Forms\Get $get) => $get('type') === 'text_image'),
                            
                        Forms\Components\Group::make()
                            ->schema([
                                Repeater::make('data.items')
                                    ->label('Boîtes de valeurs')
                                    ->schema([
                                        Textarea::make('text')->required()->label('Texte de la valeur'),
                                    ])
                                    ->defaultItems(4)
                            ])
                            ->visible(fn (\Filament\Forms\Get $get) => $get('type') === 'values'),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['type'] ?? null)
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

        public function submit(): void
    {
        $settings = BrandSetting::first() ?? new BrandSetting();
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

