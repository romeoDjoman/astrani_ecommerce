<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Concerns\Translatable;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;

class PageResource extends Resource
{
    use Translatable;

    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $modelLabel = 'Page';
    protected static ?string $pluralModelLabel = 'Pages';
    protected static ?string $navigationGroup = '📝 CONTENUS & PAGES';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Informations')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                        if ($operation !== 'create') {
                                            return;
                                        }
                                        $set('slug', \Illuminate\Support\Str::slug($state));
                                    }),
                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->readOnly()
                                    ->dehydrated()
                                    ->unique(Page::class, 'slug', ignoreRecord: true),
                                Forms\Components\Toggle::make('is_published')
                                    ->label('Publié')
                                    ->default(false),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Contenu de la page (Builder)')
                            ->schema([
                                Builder::make('content')
                                    ->label('Blocs')
                                    ->blocks([
                                        // 1. Hero
                                        Block::make('hero')
                                            ->label('En-tête (Hero)')
                                            ->icon('heroicon-m-photo')
                                            ->schema([
                                                Forms\Components\Repeater::make('slides')
                                                    ->label('Slides')
                                                    ->schema([
                                                        Forms\Components\Select::make('media_type')
                                                            ->label('Type de média')
                                                            ->options([
                                                                'image' => 'Image',
                                                                'video' => 'Vidéo',
                                                            ])
                                                            ->default('image'),
                                                        Forms\Components\FileUpload::make('media')
                                                            ->label('Média')
                                                            ->directory('hero')
                                                            ->image()
                                                            ->required(),
                                                        Forms\Components\TextInput::make('subtitle')->label('Sous-titre'),
                                                        Forms\Components\RichEditor::make('title')->label('Titre')->toolbarButtons(['bold', 'italic', 'link']),
                                                        Forms\Components\Textarea::make('description')->label('Description'),
                                                        Forms\Components\TextInput::make('cta_label')->label('Texte du bouton'),
                                                        Forms\Components\TextInput::make('cta_url')->label('Lien du bouton'),
                                                    ])
                                                    ->collapsible()
                                                    ->defaultItems(1),
                                            ]),

                                        // 2. Marquee
                                        Block::make('marquee')
                                            ->label('Bandeau Défilant (Marquee)')
                                            ->icon('heroicon-m-arrows-right-left')
                                            ->schema([
                                                Forms\Components\Repeater::make('items')
                                                    ->label('Textes')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('text')->label('Texte')->required(),
                                                    ])
                                                    ->collapsible()
                                                    ->defaultItems(3),
                                            ]),

                                        // 3. Flash Promo
                                        Block::make('flash_promo')
                                            ->label('Bannière Promo')
                                            ->icon('heroicon-m-megaphone')
                                            ->schema([
                                                Forms\Components\ColorPicker::make('background_color')->label('Couleur de fond')->default('#32231A'),
                                                Forms\Components\TextInput::make('badge_text')->label('Badge (ex: Nouvelle Collection)'),
                                                Forms\Components\TextInput::make('title')->label('Titre'),
                                                Forms\Components\TextInput::make('button_label')->label('Texte du bouton'),
                                                Forms\Components\TextInput::make('button_url')->label('Lien du bouton'),
                                            ]),

                                        // 4. Product Grid
                                        Block::make('product_grid')
                                            ->label('Grille de Produits')
                                            ->icon('heroicon-m-squares-2x2')
                                            ->schema([
                                                Forms\Components\TextInput::make('subtitle')->label('Sous-titre'),
                                                Forms\Components\TextInput::make('title')->label('Titre'),
                                                Forms\Components\Textarea::make('description')->label('Description'),
                                                Forms\Components\TextInput::make('cta_label')->label('Texte du lien'),
                                                Forms\Components\TextInput::make('cta_url')->label('Lien'),
                                                Forms\Components\TextInput::make('limit')
                                                    ->label('Nombre de produits')
                                                    ->numeric()
                                                    ->default(4),
                                                Forms\Components\TextInput::make('category_slug')
                                                    ->label('Slug Catégorie (Optionnel)'),
                                            ]),

                                        // 5. Text Media Split
                                        Block::make('text_media_split')
                                            ->label('Texte & Média')
                                            ->icon('heroicon-m-newspaper')
                                            ->schema([
                                                Forms\Components\Radio::make('image_position')
                                                    ->label('Position de l\'image')
                                                    ->options([
                                                        'left' => 'Gauche',
                                                        'right' => 'Droite',
                                                    ])
                                                    ->default('right')
                                                    ->inline(),
                                                Forms\Components\FileUpload::make('image')
                                                    ->label('Image')
                                                    ->directory('pages')
                                                    ->image(),
                                                Forms\Components\TextInput::make('subtitle')->label('Sous-titre'),
                                                Forms\Components\RichEditor::make('title')->label('Titre'),
                                                Forms\Components\RichEditor::make('content')->label('Contenu'),
                                                Forms\Components\Textarea::make('quote')->label('Citation (Optionnel)'),
                                                Forms\Components\TextInput::make('cta_label')->label('Texte du bouton'),
                                                Forms\Components\TextInput::make('cta_url')->label('Lien du bouton'),
                                            ]),

                                        // 6. Quote
                                        Block::make('quote_block')
                                            ->label('Citation')
                                            ->icon('heroicon-m-chat-bubble-bottom-center-text')
                                            ->schema([
                                                Forms\Components\TextInput::make('subtitle')->label('Sous-titre'),
                                                Forms\Components\Textarea::make('quote')->label('Citation')->required(),
                                                Forms\Components\TextInput::make('author')->label('Auteur'),
                                            ]),

                                        // 7. Reassurance
                                        Block::make('reassurance')
                                            ->label('Réassurance (Avantages)')
                                            ->icon('heroicon-m-shield-check')
                                            ->schema([
                                                Forms\Components\Repeater::make('features')
                                                    ->label('Avantages')
                                                    ->schema([
                                                        Forms\Components\Select::make('icon')
                                                            ->label('Icône')
                                                            ->options([
                                                                'Truck' => 'Camion de livraison',
                                                                'ShieldCheck' => 'Bouclier (Sécurité)',
                                                                'Headphones' => 'Casque (Support)',
                                                                'Star' => 'Étoile',
                                                                'Heart' => 'Cœur',
                                                                'CheckCircle' => 'Coche',
                                                                'Package' => 'Colis',
                                                                'RefreshCcw' => 'Retour',
                                                            ])
                                                            ->required(),
                                                        Forms\Components\TextInput::make('title')->label('Titre')->required(),
                                                        Forms\Components\Textarea::make('description')->label('Description')->required(),
                                                    ])
                                                    ->collapsible()
                                                    ->defaultItems(3),
                                            ]),

                                        // 8. Partners Logo
                                        Block::make('partners_logo')
                                            ->label('Logos Partenaires')
                                            ->icon('heroicon-m-user-group')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')->label('Titre')->default('Nos Partenaires'),
                                                Forms\Components\TextInput::make('subtitle')->label('Sous-titre'),
                                                Forms\Components\TextInput::make('cta_label')->label('Texte du lien'),
                                                Forms\Components\TextInput::make('cta_url')->label('Lien'),
                                                Forms\Components\Repeater::make('logos')
                                                    ->label('Logos')
                                                    ->schema([
                                                        Forms\Components\FileUpload::make('image')->label('Logo')->directory('partners')->image()->required(),
                                                        Forms\Components\TextInput::make('name')->label('Nom du partenaire'),
                                                    ])
                                                    ->collapsible(),
                                            ]),

                                        // 9. Values List
                                        Block::make('values_list')
                                            ->label('Liste de Valeurs')
                                            ->icon('heroicon-m-sparkles')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')->label('Titre')->default('Nos Valeurs'),
                                                Forms\Components\Repeater::make('items')
                                                    ->label('Valeurs')
                                                    ->schema([
                                                        Forms\Components\Textarea::make('text')->label('Texte de la valeur')->required(),
                                                    ])
                                                    ->collapsible(),
                                            ]),
                                    ])
                                    ->collapsible()
                                    ->cloneable(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Publié')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
