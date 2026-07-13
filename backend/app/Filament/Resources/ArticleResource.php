<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Filament\Resources\ArticleResource\RelationManagers;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Catalogue';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('marque')
                    ->required()
                    ->maxLength(100)
                    ->default('Bourgeoisie'),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('prix')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('prix_solde')
                    ->numeric(),
                Forms\Components\TextInput::make('stock')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('poids')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('categorie_nom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('tailles')
                    ->maxLength(255),
                Forms\Components\TextInput::make('couleurs')
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('date_ajout'),
                Forms\Components\DateTimePicker::make('date_modification'),
                Forms\Components\Repeater::make('pictures')
                    ->relationship('pictures')
                    ->schema([
                        Forms\Components\FileUpload::make('filename')
                            ->image()
                            ->directory('products')
                            ->required(),
                    ])
                    ->orderColumn('sort_order')
                    ->columnSpanFull(),
            ]);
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
                Tables\Columns\TextColumn::make('categorie_nom')
                    ->searchable(),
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
