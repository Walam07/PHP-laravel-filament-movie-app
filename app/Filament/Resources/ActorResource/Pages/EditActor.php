<?php

namespace App\Filament\Resources\ActorResource\Pages;

use App\Filament\Resources\ActorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditActor extends EditRecord
{
    protected static string $resource = ActorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\Action::make('manageMovies')
                ->label('Manage Movies')
                ->icon('heroicon-o-film')
                ->url(fn (): string => ActorResource::getUrl('edit', ['record' => $this->record, 'tab' => 'movies-relation-manager'])),
            Actions\DeleteAction::make(),
        ];
    }
}