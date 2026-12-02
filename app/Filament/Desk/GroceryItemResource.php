<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GroceryItemResource\Pages;
use App\Models\GroceryItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GroceryItemResource extends Resource
{
    protected static ?string $model = GroceryItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'Groceries';

    protected static ?string $modelLabel = 'Grocery List';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('item')->label('Item')->required()->maxLength(180),
                Forms\Components\TextInput::make('aisle')->label('Aisle')->required()->maxLength(180),
                Forms\Components\TextInput::make('qty')->label('Quantity')->required()->maxLength(180),
                Forms\Components\Toggle::make('in_cart')->label('In the cart'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('aisle')->label('Aisle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('qty')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('in_cart')->label('In the cart')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
