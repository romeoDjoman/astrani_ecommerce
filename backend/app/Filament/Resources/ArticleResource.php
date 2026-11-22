<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Filament\Resources\ArticleResource\RelationManagers;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ArticleResource extends Resource
{
    use Translatable;

    protected static ?string $model = Article::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Catalogue';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()->schema([
                    Forms\Components\Section::make('Informations générales')
                        ->schema([
                            Forms\Components\TextInput::make('nom')
                                ->label('Nom du produit')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('marque')
                                ->required()
                                ->maxLength(100)
                                ->default('Bourgeoisie'),
                            Forms\Components\Select::make('categorie_id')
                                ->label('Catégorie Principale')
                                ->relationship('categorie', 'categorie')
                                ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('categorie', 'fr', false) ?: $record->categorie)
                                ->required(),
                            Forms\Components\Select::make('sous_categorie_id')
                                ->label('Sous-catégorie')
                                ->relationship('sousCategorie', 'sous_categorie')
                                ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('sous_categorie', 'fr', false) ?: $record->sous_categorie)
                                ->required(),
                            Forms\Components\RichEditor::make('description')
                                ->label('Description du produit')
                                ->columnSpanFull(),
                            Forms\Components\Repeater::make('perks_data')
                                ->label('Avantages Produit (Réassurance)')
                                ->schema([
                                    Forms\Components\TextInput::make('title')
                                        ->label('Titre')
                                        ->required(),
                                    Forms\Components\TextInput::make('description')
                                        ->label('Description')
                                        ->required(),
                                    Forms\Components\TextInput::make('icon')
                                        ->label('Icône (Lucide)')
                                        ->placeholder('ex: truck, shield, rotate-ccw')
                                        ->required(),
                                ])
                                ->columns(3)
                                ->columnSpanFull(),
                        ])->columns(2),

                    Forms\Components\Section::make('Images du produit')
                        ->schema([
                            Forms\Components\FileUpload::make('image_packshot')
                                ->label('Image Principale (Packshot - Accueil & Collection)')
                                ->image()
                                ->imageResizeMode('cover')
                                ->imageResizeTargetWidth('1920')
                                ->imageResizeTargetHeight('1920')
                                ->imageResizeUpscale(false)
                                ->directory('products')
                                ->getUploadedFileNameForStorageUsing(
                                    fn (\Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file, callable $get): string => (string) str($get('nom') ? $get('nom') . '-packshot' : 'packshot')
                                        ->slug()
                                        ->append('-', uniqid(), '.', $file->getClientOriginalExtension())
                                 )
                                ->imageEditor()
                                ->columnSpanFull(),
                            Forms\Components\FileUpload::make('image_lifestyle')
                                ->label('Image d\'ambiance (Lifestyle - Optionnel)')
                                ->image()
                                ->imageResizeMode('cover')
                                ->imageResizeTargetWidth('1920')
                                ->imageResizeTargetHeight('1920')
                                ->imageResizeUpscale(false)
                                ->directory('products')
                                ->getUploadedFileNameForStorageUsing(
                                    fn (\Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file, callable $get): string => (string) str($get('nom') ? $get('nom') . '-lifestyle' : 'lifestyle')
                                        ->slug()
                                        ->append('-', uniqid(), '.', $file->getClientOriginalExtension())
                                )
                                ->imageEditor()
                                ->columnSpanFull(),
                            Forms\Components\Repeater::make('pictures')
                                ->relationship('pictures')
                                ->label('Galerie (Miniatures de la page détail)')
                                ->schema([
                                    Forms\Components\FileUpload::make('filename')
                                        ->label('Image')
                                        ->image()
                                        ->imageResizeMode('cover')
                                        ->imageResizeTargetWidth('1920')
                                        ->imageResizeTargetHeight('1920')
                                        ->imageResizeUpscale(false)
                                        ->directory('products')
                                        ->getUploadedFileNameForStorageUsing(
                                            fn (\Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file, callable $get): string => (string) str($get('../../nom') ? $get('../../nom') . '-galerie' : 'galerie')
                                                ->slug()
                                                ->append('-', uniqid(), '.', $file->getClientOriginalExtension())
                                        )
                                        ->imageEditor()
                                        ->required(),
                                    Forms\Components\TextInput::make('color_tag')
                                        ->label('Tag de couleur')
                                        ->placeholder('Ex: Bleu, Vert, Cuir lisse'),
                                ])
                                ->grid(3)
                                ->orderColumn('sort_order')
                                ->collapsible()
                                ->columnSpanFull(),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()->schema([
                    Forms\Components\Section::make('Tarification & Inventaire')
                        ->schema([
                            Forms\Components\TextInput::make('prix')
                                ->label('Prix normal')
                                ->required()
                                ->numeric()
                                ->prefix('FCFA'),
                            Forms\Components\TextInput::make('prix_solde')
                                ->label('Prix soldé')
                                ->numeric()
                                ->prefix('FCFA'),
                            Forms\Components\TextInput::make('stock')
                                ->label('Quantité en stock')
                                ->numeric()
                                ->default(0),
                            Forms\Components\TextInput::make('poids')
                                ->label('Poids (kg)')
                                ->required()
                                ->numeric(),
                        ]),
                        
                    Forms\Components\Section::make('Variations')
                        ->schema([
                            Forms\Components\TagsInput::make('tailles')
                                ->label('Tailles disponibles')
                                ->separator(',')
                                ->placeholder('Ajouter une taille (puis Entrée)'),
                            Forms\Components\TagsInput::make('couleurs')
                                ->label('Couleurs disponibles')
                                ->separator(',')
                                ->placeholder('Ajouter une couleur (puis Entrée)'),
                        ]),
                        
                    Forms\Components\Section::make('Métadonnées')
                        ->schema([
                            Forms\Components\DateTimePicker::make('date_ajout')
                                ->label('Date d\'ajout')
                                ->default(now()),
                            Forms\Components\DateTimePicker::make('date_modification')
                                ->label('Dernière modification')
                                ->default(now()),
                        ]),

                    Forms\Components\Section::make('Contacts')
                        ->schema([
                            Forms\Components\TextInput::make('whatsapp_link')
                                ->label('Lien ou numéro WhatsApp')
                                ->placeholder('Ex: https://wa.me/22500000000')
                                ->helperText('Lien WhatsApp spécifique pour ce produit (traduisible).'),
                        ]),

                    Forms\Components\Section::make('Avantages Produit (Réassurance)')
                        ->schema([
                            Forms\Components\Repeater::make('perks_data')
                                ->label('Liste des avantages')
                                ->schema([
                                    Forms\Components\TextInput::make('title')
                                        ->label('Titre')
                                        ->placeholder('Ex: Livraison offerte')
                                        ->required(),
                                    Forms\Components\TextInput::make('description')
                                        ->label('Description')
                                        ->placeholder('Ex: dès 500€')
                                        ->required(),
                                    Forms\Components\TextInput::make('icon')
                                        ->label('Nom de l\'icône (Lucide)')
                                        ->placeholder('Ex: truck, rotate-ccw, hammer')
                                        ->helperText('Utilisez les noms d\'icônes de lucide.dev (en anglais)')
                                        ->required(),
                                ])
                                ->columns(3)
                                ->defaultItems(0)
                                ->reorderable(true)
                                ->collapsible(),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('marque')
                    ->searchable(),
                Tables\Columns\TextColumn::make('prix')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('prix_solde')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('poids')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('categorie.categorie')
                    ->label('Catégorie')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sousCategorie.sous_categorie')
                    ->label('Sous-catégorie')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tailles')
                    ->searchable(),
                Tables\Columns\TextColumn::make('couleurs')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_ajout')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_modification')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
