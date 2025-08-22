<?php

namespace App\Filament\Resources\VenueResource\Pages;

use App\Filament\Resources\MovieResource;
use App\Filament\Resources\VenueResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVenue extends EditRecord
{
    protected static string $resource = VenueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\Action::make('manageMovies')
                ->label('Manage Movies')
                ->icon('heroicon-o-film')
                ->url(fn (): string => MovieResource::getUrl('edit', ['record' => $this->record, 'tab' => 'movies-relation-manager'])),
            Actions\DeleteAction::make(),
        ];
    }
}