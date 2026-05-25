<?php

namespace App\Filament\Resources\PaketTransactionResource\Pages;

use App\Filament\Resources\PaketTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPaketTransactions extends ListRecords
{
    protected static string $resource = PaketTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
