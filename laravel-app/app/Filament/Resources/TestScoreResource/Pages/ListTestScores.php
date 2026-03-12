<?php

namespace App\Filament\Resources\TestScoreResource\Pages;

use App\Filament\Resources\TestScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTestScores extends ListRecords
{
    protected static string $resource = TestScoreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
