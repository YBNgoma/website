<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentProfileResource\Pages;
use App\Filament\Resources\StudentProfileResource\RelationManagers;
use App\Models\StudentProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentProfileResource extends Resource
{
    protected static ?string $model = StudentProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Student Link')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name', fn (Builder $query) => $query->where('role', 'student'))
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Student'),
                    ]),
                Forms\Components\Section::make('Academic & Financial Info')
                    ->schema([
                        Forms\Components\TextInput::make('attendance')
                            ->required()
                            ->numeric()
                            ->default(100)
                            ->suffix('%'),
                        Forms\Components\TextInput::make('gpa')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->label('GPA'),
                        Forms\Components\TextInput::make('fee_balance')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->prefix('$'),
                        Forms\Components\DatePicker::make('fee_due_date')
                            ->label('Fee Due Date'),
                    ])->columns(2),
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
                Tables\Columns\TextColumn::make('attendance')
                    ->numeric()
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('gpa')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fee_balance')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fee_due_date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('downloadReport')
                    ->label('Marklist')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn (StudentProfile $record) => route('student.report.marklist', $record))
                    ->openUrlInNewTab(),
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
            RelationManagers\TestScoresRelationManager::class,
            RelationManagers\QuizSubmissionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentProfiles::route('/'),
            'create' => Pages\CreateStudentProfile::route('/create'),
            'edit' => Pages\EditStudentProfile::route('/{record}/edit'),
        ];
    }
}
