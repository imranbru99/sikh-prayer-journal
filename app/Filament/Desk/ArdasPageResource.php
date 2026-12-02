<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ArdasPageResource\Pages;
use App\Models\ArdasPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ArdasPageResource extends Resource
{
    protected static ?string $model = ArdasPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Journal';

    protected static ?string $modelLabel = 'Sikh Prayer Journal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('page_title')->label('Page')->required()->maxLength(180),
                Forms\Components\DatePicker::make('offered_on')->label('Date'),
                Forms\Components\TextInput::make('included_name')->label('Included')->required()->maxLength(180),
                Forms\Components\Toggle::make('private')->label('Private'),
                Forms\Components\Toggle::make('at_gurdwara')->label('At gurdwara'),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Textarea::make('words')->label('Words')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page_title')->label('Page')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('offered_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('included_name')->label('Included')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('private')->label('Private')->boolean(),
                Tables\Columns\IconColumn::make('at_gurdwara')->label('At gurdwara')->boolean(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('words')->label('Words')->limit(40)->toggleable(),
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
