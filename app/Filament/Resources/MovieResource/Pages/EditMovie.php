<?php

namespace App\Filament\Resources\MovieResource\Pages;

use App\Filament\Resources\MovieResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMovie extends EditRecord
{
    protected static string $resource = MovieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\Action::make('manageActors')
                ->label('Manage Actors')
                ->icon('heroicon-o-user-group')
                ->url(fn (): string => MovieResource::getUrl('edit', ['record' => $this->record, 'tab' => 'actors-relation-manager'])),
            Actions\Action::make('manageDirectors')
                ->label('Manage Directors')
                ->icon('heroicon-o-camera')
                ->url(fn (): string => MovieResource::getUrl('edit', ['record' => $this->record, 'tab' => 'directors-relation-manager'])),
            Actions\Action::make('manageVenues')
                ->label('Manage Venues')
                ->icon('heroicon-o-building-office')
                ->url(fn (): string => MovieResource::getUrl('edit', ['record' => $this->record, 'tab' => 'venues-relation-manager'])),
            Actions\Action::make('manageVendors')
                ->label('Manage Vendors')
                ->icon('heroicon-o-truck')
                ->url(fn (): string => MovieResource::getUrl('edit', ['record' => $this->record, 'tab' => 'vendors-relation-manager'])),
            Actions\DeleteAction::make(),
        ];
    }
}