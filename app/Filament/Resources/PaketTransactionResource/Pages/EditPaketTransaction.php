<?php

namespace App\Filament\Resources\PaketTransactionResource\Pages;

use App\Filament\Resources\PaketTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPaketTransaction extends EditRecord
{
    protected static string $resource = PaketTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
