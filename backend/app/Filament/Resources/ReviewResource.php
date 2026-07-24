<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Filament\Resources\ReviewResource\RelationManagers;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';
    protected static ?string $navigationGroup = 'Boutique';
    protected static ?string $modelLabel = 'Avis Client';
    protected static ?string $pluralModelLabel = 'Avis Clients';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->label('Utilisateur (optionnel)'),
                Forms\Components\Select::make('article_id')
                    ->relationship('article', 'nom')
                    ->required()
                    ->searchable()
                    ->label('Article'),
                Forms\Components\Select::make('rating')
                    ->required()
                    ->options([
                        1 => '1 Étoile',
                        2 => '2 Étoiles',
                        3 => '3 Étoiles',
                        4 => '4 Étoiles',
                        5 => '5 Étoiles',
                    ])
                    ->default(5)
                    ->label('Note'),
                Forms\Components\Textarea::make('comment')
                    ->columnSpanFull()
                    ->label('Commentaire'),
                Forms\Components\Toggle::make('is_approved')
                    ->required()
                    ->label('Approuvé (visible sur le site)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.email')
                    ->sortable()
                    ->searchable()
                    ->label('Utilisateur'),
                Tables\Columns\TextColumn::make('article.nom')
                    ->sortable()
                    ->searchable()
                    ->limit(30)
                    ->label('Article'),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable()
                    ->label('Note'),
                Tables\Columns\ToggleColumn::make('is_approved')
                    ->label('Approuvé'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Date de création'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Statut d\'approbation')
                    ->placeholder('Tous les avis')
                    ->trueLabel('Approuvés')
                    ->falseLabel('En attente'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
