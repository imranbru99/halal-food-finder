<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HalalPlaceResource\Pages;
use App\Models\HalalPlace;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HalalPlaceResource extends Resource
{
    protected static ?string $model = HalalPlace::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Halal';

    protected static ?string $modelLabel = 'Halal Food Finder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('place_name')->label('Restaurant')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\TextInput::make('certifier')->label('Certification')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Last checked'),
                Forms\Components\Toggle::make('current')->label('Certificate current'),
                Forms\Components\TextInput::make('cuisine')->label('Cuisine')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('place_name')->label('Restaurant')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('certifier')->label('Certification')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Last checked')->date()->sortable(),
                Tables\Columns\IconColumn::make('current')->label('Certificate current')->boolean(),
                Tables\Columns\TextColumn::make('cuisine')->label('Cuisine')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
