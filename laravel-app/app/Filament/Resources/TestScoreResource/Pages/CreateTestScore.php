<?php

namespace App\Filament\Resources\TestScoreResource\Pages;

use App\Filament\Resources\TestScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTestScore extends CreateRecord
{
    protected static string $resource = TestScoreResource::class;
}
