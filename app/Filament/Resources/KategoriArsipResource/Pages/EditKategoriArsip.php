<?php

namespace App\Filament\Resources\KategoriArsipResource\Pages;

use App\Filament\Resources\KategoriArsipResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKategoriArsip extends EditRecord
{
    protected static string $resource = KategoriArsipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
