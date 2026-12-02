<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ParallelVerseResource\Pages;
use App\Models\ParallelVerse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ParallelVerseResource extends Resource
{
    protected static ?string $model = ParallelVerse::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Parallels';

    protected static ?string $modelLabel = 'Bible Translation Compare';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('verse_ref')->label('Verse')->required()->maxLength(180),
                Forms\Components\TextInput::make('left_text')->label('First translation')->required()->maxLength(180),
                Forms\Components\Select::make('right_name')->label('Second translation')->options(['kjv' => 'Kjv', 'esv' => 'Esv', 'niv' => 'Niv', 'nrsv' => 'Nrsv', 'nab' => 'Nab'])->required(),
                Forms\Components\DatePicker::make('compared_on')->label('Compared'),
                Forms\Components\TextInput::make('difference')->label('Difference you noticed')->required()->maxLength(180),
                Forms\Components\Toggle::make('teach')->label('Use in teaching'),
                Forms\Components\Textarea::make('comment')->label('Comment')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('verse_ref')->label('Verse')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('left_text')->label('First translation')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('right_name')->label('Second translation')->badge()->searchable(),
                Tables\Columns\TextColumn::make('compared_on')->label('Compared')->date()->sortable(),
                Tables\Columns\TextColumn::make('difference')->label('Difference you noticed')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('teach')->label('Use in teaching')->boolean(),
                Tables\Columns\TextColumn::make('comment')->label('Comment')->limit(40)->toggleable(),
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
