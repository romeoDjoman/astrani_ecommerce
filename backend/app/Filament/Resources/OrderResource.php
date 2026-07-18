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
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('user_id')
                    ->numeric(),
                Forms\Components\DateTimePicker::make('order_date'),
                Forms\Components\TextInput::make('billing_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('billing_prenom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('billing_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('billing_phone')
                    ->tel()
                    ->required()
                    ->maxLength(20),
                Forms\Components\Textarea::make('shipping_address')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('delivery_point_id')
                    ->numeric(),
                Forms\Components\TextInput::make('payment_method')
                    ->required()
                    ->maxLength(50),
                Forms\Components\TextInput::make('payment_details')
                    ->maxLength(1000),
                Forms\Components\TextInput::make('mobile_number')
                    ->maxLength(20),
                Forms\Components\TextInput::make('order_subtotal')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('order_discount')
                    ->required()
                    ->numeric()
                    ->default(0.00),
                Forms\Components\TextInput::make('shipping_cost')
                    ->required()
                    ->numeric()
                    ->default(0.00),
                Forms\Components\TextInput::make('order_total')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('promo_code')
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
                Forms\Components\TextInput::make('order_status')
                    ->required()
                    ->maxLength(50)
                    ->default('pending'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('session_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('order_date')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('billing_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('billing_prenom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('billing_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('billing_phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('delivery_point_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->searchable(),
                Tables\Columns\TextColumn::make('payment_details')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mobile_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order_subtotal')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('order_discount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('shipping_cost')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('order_total')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('promo_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order_status')
                    ->searchable(),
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
