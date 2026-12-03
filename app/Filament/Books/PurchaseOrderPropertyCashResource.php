<?php

namespace App\Filament\Books;

use App\Filament\Books\PurchaseOrderPropertyCashResource\Pages;
use App\Models\PurchaseOrderPropertyCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PurchaseOrderPropertyCashResource extends Resource
{
    protected static ?string $model = PurchaseOrderPropertyCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Silvertable';

    protected static ?string $modelLabel = 'Money · Silvertable';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\TextInput::make('late_fee')->label('Late fee')->numeric(),
                Forms\Components\Toggle::make('approved_flag')->label('Approved'),
                Forms\Components\Textarea::make('money_note')->label('Money note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('net_amount')->label('Net')->numeric(),
                Forms\Components\TextInput::make('paid_amount')->label('Paid')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('late_fee')->label('Late fee')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('approved_flag')->label('Approved')->boolean(),
                Tables\Columns\TextColumn::make('money_note')->label('Money note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('net_amount')->label('Net')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('paid_amount')->label('Paid')->searchable()->sortable(),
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
