<?php

namespace App\Filament\Resources\TestScoreResource\Pages;

use App\Filament\Resources\TestScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTestScore extends EditRecord
{
    protected static string $resource = TestScoreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
