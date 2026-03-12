<?php

namespace App\Filament\Resources\QuizSubmissionResource\Pages;

use App\Filament\Resources\QuizSubmissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListQuizSubmissions extends ListRecords
{
    protected static string $resource = QuizSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
