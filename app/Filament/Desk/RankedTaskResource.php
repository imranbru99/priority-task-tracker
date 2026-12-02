<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RankedTaskResource\Pages;
use App\Models\RankedTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RankedTaskResource extends Resource
{
    protected static ?string $model = RankedTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-arrow-up';

    protected static ?string $navigationLabel = 'Rank';

    protected static ?string $modelLabel = 'Priority Task Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\TextInput::make('rank')->label('Rank')->numeric(),
                Forms\Components\Select::make('impact')->label('Impact')->options(['now' => 'Now', 'soon' => 'Soon', 'later' => 'Later'])->required(),
                Forms\Components\Toggle::make('blocked')->label('Blocked'),
                Forms\Components\Textarea::make('why')->label('Why this rank')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rank')->label('Rank')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('impact')->label('Impact')->badge()->searchable(),
                Tables\Columns\IconColumn::make('blocked')->label('Blocked')->boolean(),
                Tables\Columns\TextColumn::make('why')->label('Why this rank')->limit(40)->toggleable(),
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
