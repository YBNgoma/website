<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClubResource\Pages;
use App\Filament\Resources\ClubResource\RelationManagers;
use App\Models\Club;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ClubResource extends Resource
{
    protected static ?string $model = Club::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                        Forms\Components\TextInput::make('slug')
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->maxLength(255)
                            ->unique(Club::class, 'slug', ignoreRecord: true),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->required(),
                        Forms\Components\TextInput::make('teacher_in_charge')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Design & Content')
                    ->schema([
                        Forms\Components\Select::make('texture_theme')
                            ->options([
                                'circuit' => 'Circuit',
                                'marble' => 'Marble',
                                'waves' => 'Waves',
                                'curtain' => 'Curtain',
                            ])
                            ->default('circuit')
                            ->required(),
                        Forms\Components\FileUpload::make('badge_icon')
                            ->image()
                            ->directory('club-badges'),
                        Forms\Components\Textarea::make('description')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Latest Update')
                    ->schema([
                        Forms\Components\TextInput::make('latest_update.title')
                            ->label('Update Title'),
                        Forms\Components\DatePicker::make('latest_update.date')
                            ->label('Update Date'),
                        Forms\Components\FileUpload::make('latest_update.photo')
                            ->image()
                            ->directory('club-updates')
                            ->label('Update Photo'),
                    ])->columns(3),

                Forms\Components\Section::make('Gallery')
                    ->schema([
                        Forms\Components\Repeater::make('gallery')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->image()
                                    ->directory('club-gallery')
                                    ->required(),
                                Forms\Components\TextInput::make('caption')
                                    ->maxLength(255),
                            ])
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['caption'] ?? null),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('badge_icon')
                    ->circular()
                    ->label('Badge'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('teacher_in_charge')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('texture_theme')
                    ->label('Theme'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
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
            'index' => Pages\ListClubs::route('/'),
            'create' => Pages\CreateClub::route('/create'),
            'edit' => Pages\EditClub::route('/{record}/edit'),
        ];
    }
}
