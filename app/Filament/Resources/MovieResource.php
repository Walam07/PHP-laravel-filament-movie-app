<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MovieResource\Pages;
use App\Filament\Resources\MovieResource\RelationManagers;
use App\Models\Movie;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MovieResource extends Resource
{
    protected static ?string $model = Movie::class;

    protected static ?string $navigationIcon = 'heroicon-o-film';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('release_year')
                    ->required()
                    ->numeric()
                    ->maxLength(4),
                Forms\Components\Select::make('director_id')
                    ->relationship('director', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('venue_id')
                    ->relationship('venue', 'name')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('vendor_id')
                    ->relationship('vendor', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('director.name')->searchable(),
                Tables\Columns\TextColumn::make('release_year'),
                Tables\Columns\TextColumn::make('venue.name'),
                Tables\Columns\TextColumn::make('vendor.name'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('view_modal')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->modalContent(fn (Movie $record): Infolist => Infolist::make()
                        ->record($record)
                        ->schema([
                            TextEntry::make('title'),
                            TextEntry::make('director.name'),
                            TextEntry::make('release_year'),
                            TextEntry::make('venue.name'),
                            TextEntry::make('vendor.name'),
                        ])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            RelationManagers\ActorsRelationManager::class,
            RelationManagers\VenuesRelationManager::class,
            RelationManagers\VendorsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMovies::route('/'),
            'create' => Pages\CreateMovie::route('/create'),
            'edit' => Pages\EditMovie::route('/{record}/edit'),
        ];
    }
}