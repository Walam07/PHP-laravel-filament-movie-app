<?php

namespace App\Filament\Resources\DirectorResource\Pages;

use App\Filament\Resources\DirectorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDirector extends EditRecord
{
    protected static string $resource = DirectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\Action::make('manageMovies')
                ->label('Manage Movies')
                ->icon('heroicon-o-film')
                ->url(fn (): string => DirectorResource::getUrl('edit', ['record' => $this->record, 'tab' => 'movies-relation-manager'])),
            Actions\DeleteAction::make(),
        ];
    }
}