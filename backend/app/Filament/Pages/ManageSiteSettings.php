<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Paramètres du Site';
    protected static ?string $navigationLabel = 'Réglages généraux';
    protected static ?string $title = 'Réglages du site';
    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current());
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Fiche produit')->schema([
                Forms\Components\Toggle::make('product.show_free_delivery')->label('Afficher la mention livraison offerte'),
                Forms\Components\TextInput::make('product.free_delivery_text')->label('Texte livraison offerte')->maxLength(120),
                Forms\Components\Toggle::make('product.show_size_guide')->label('Afficher le guide des tailles'),
                Forms\Components\Toggle::make('product.whatsapp_enabled')->label('Afficher Commander sur WhatsApp'),
                Forms\Components\TextInput::make('product.whatsapp_number')->label('Numéro WhatsApp')->tel()->helperText('Format international, ex. +33627048985'),
                Forms\Components\Textarea::make('product.whatsapp_message')->label('Message WhatsApp')->rows(4)->helperText('Variables : {product}, {reference}, {size}, {color}, {price}, {url}'),
            ]),
            Forms\Components\Section::make('Commande')->schema([
                Forms\Components\Textarea::make('checkout.privacy_notice')->label('Mention de protection des données')->rows(3),
                Forms\Components\TextInput::make('checkout.privacy_url')->label('Lien vers la politique de confidentialité')->url()->default('/politique-confidentialite'),
            ]),
            Forms\Components\Section::make('Contact')->schema([
                Forms\Components\TagsInput::make('contact.subjects')->label('Sujets disponibles'),
                Forms\Components\Textarea::make('contact.privacy_notice')->label('Mention de protection des données')->rows(3),
                Forms\Components\TextInput::make('contact.privacy_url')->label('Lien vers la politique de confidentialité')->default('/politique-confidentialite'),
            ]),
        ])->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [Action::make('save')->label('Enregistrer')->submit('save')];
    }

    public function save(): void
    {
        SiteSetting::query()->firstOrCreate([], ['settings' => SiteSetting::defaults()])->update(['settings' => $this->form->getState()]);
        Notification::make()->title('Réglages enregistrés')->success()->send();
    }
}
