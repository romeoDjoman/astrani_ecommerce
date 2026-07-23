<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Ventes';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('session_id')
                    ->disabled()
                    ->maxLength(255),
                Forms\Components\TextInput::make('user_id')
                    ->disabled()
                    ->numeric(),
                Forms\Components\DateTimePicker::make('order_date')
                    ->disabled(),
                Forms\Components\TextInput::make('billing_name')
                    ->disabled()
                    ->maxLength(255),
                Forms\Components\TextInput::make('billing_prenom')
                    ->disabled()
                    ->maxLength(255),
                Forms\Components\TextInput::make('billing_email')
                    ->disabled()
                    ->email()
                    ->maxLength(255),
                Forms\Components\TextInput::make('billing_phone')
                    ->disabled()
                    ->tel()
                    ->maxLength(20),
                Forms\Components\Textarea::make('shipping_address')
                    ->disabled()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('delivery_point_id')
                    ->disabled()
                    ->numeric(),
                Forms\Components\TextInput::make('payment_method')
                    ->disabled()
                    ->maxLength(50),
                Forms\Components\TextInput::make('payment_details')
                    ->disabled()
                    ->maxLength(1000),
                Forms\Components\TextInput::make('mobile_number')
                    ->disabled()
                    ->maxLength(20),
                Forms\Components\TextInput::make('order_subtotal')
                    ->disabled()
                    ->numeric(),
                Forms\Components\TextInput::make('order_discount')
                    ->disabled()
                    ->numeric()
                    ->default(0.00),
                Forms\Components\TextInput::make('shipping_cost')
                    ->disabled()
                    ->numeric()
                    ->default(0.00),
                Forms\Components\TextInput::make('order_total')
                    ->disabled()
                    ->numeric(),
                Forms\Components\TextInput::make('promo_code')
                    ->disabled()
                    ->maxLength(50),
                Forms\Components\Fieldset::make('Informations de Livraison')
                    ->schema([
                        Forms\Components\TextInput::make('carrier')
                            ->label('Transporteur')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tracking_url')
                            ->label('Lien de suivi')
                            ->url()
                            ->maxLength(255),
                    ]),
                Forms\Components\Select::make('status')
                    ->options(\App\Enums\OrderStatus::class)
                    ->required()
                    ->default('pending'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tracking_number')
                    ->label('N° Suivi')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('order_date')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('billing_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('billing_prenom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order_total')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
