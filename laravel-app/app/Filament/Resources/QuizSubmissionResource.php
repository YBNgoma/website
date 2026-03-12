<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizSubmissionResource\Pages;
use App\Filament\Resources\QuizSubmissionResource\RelationManagers;
use App\Models\QuizSubmission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QuizSubmissionResource extends Resource
{
    protected static ?string $model = QuizSubmission::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Select::make('quiz_id')
                            ->relationship('quiz', 'title')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name', fn (Builder $query) => $query->where('role', 'student'))
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Student'),
                        Forms\Components\TextInput::make('score')
                            ->required()
                            ->numeric()
                            ->step(0.01),
                    ])->columns(3),
                Forms\Components\Section::make('Submission Details')
                    ->schema([
                        Forms\Components\KeyValue::make('answers')
                            ->required()
                            ->keyLabel('Question')
                            ->valueLabel('Answer'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('quiz.title')
                    ->label('Quiz')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('score')
                    ->numeric()
                    ->suffix('%')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 80 => 'success',
                        $state >= 50 => 'warning',
                        default => 'danger',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuizSubmissions::route('/'),
            'create' => Pages\CreateQuizSubmission::route('/create'),
            'edit' => Pages\EditQuizSubmission::route('/{record}/edit'),
        ];
    }
}
