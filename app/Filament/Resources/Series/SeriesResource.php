<?php

namespace App\Filament\Resources\Series;

use App\Filament\Resources\Series\Pages\CreateSeries;
use App\Filament\Resources\Series\Pages\EditSeries;
use App\Filament\Resources\Series\Pages\ListSeries;
use App\Models\Genre;
use App\Models\Series;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class SeriesResource extends Resource
{
    protected static ?string $model = Series::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tv';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Series';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('genre_id')
                    ->relationship('genre', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Genre'),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->label('Judul'),

                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->label('Slug'),

                RichEditor::make('description')
                    ->required()
                    ->maxLength(5000)
                    ->label('Deskripsi')
                    ->columnSpanFull(),

                FileUpload::make('thumbnail')
                    ->required()
                    ->image()
                    ->disk('public')
                    ->directory('series-thumbnails')
                    ->label('Thumbnail'),

                TextInput::make('age_rating')
                    ->required()
                    ->maxLength(255)
                    ->label('Rating Usia'),

                TextInput::make('release_year')
                    ->required()
                    ->numeric()
                    ->label('Tahun Rilis'),

                Toggle::make('is_trending')
                    ->label('Trending')
                    ->required()
                    ->default(false),

                Toggle::make('is_top_choice')
                    ->label('Top Choice')
                    ->required()
                    ->default(false),

                Repeater::make('episodes')
                    ->relationship('episodes')
                    ->schema([
                        TextInput::make('episode_number')
                            ->required()
                            ->maxLength(255)
                            ->label('Nomor Episode'),

                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->label('Judul'),

                        TextInput::make('description')
                            ->maxLength(255)
                            ->label('Deskripsi'),

                        FileUpload::make('video')
                            ->required()
                            ->disk('public')
                            ->directory('episodes')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                            ->label('Video'),

                        Toggle::make('is_locked')
                            ->label('Dikunci')
                            ->required()
                            ->default(false),

                        TextInput::make('unlock_cost')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->label('Koin untuk Membuka'),
                    ])
                    ->label('Episode')
                    ->columnSpanFull()
                    ->grid(2)
                    ->collapsed(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('genre.name')
                    ->searchable()
                    ->label('Genre'),

                TextColumn::make('title')
                    ->searchable()
                    ->label('Judul'),

                TextColumn::make('slug')
                    ->searchable()
                    ->label('Slug'),

                TextColumn::make('age_rating')
                    ->searchable()
                    ->label('Rating Usia'),

                TextColumn::make('release_year')
                    ->sortable()
                    ->label('Tahun Rilis'),

                TextColumn::make('episodes_count')
                    ->counts('episodes')
                    ->label('Episode'),

                ToggleColumn::make('is_trending')
                    ->label('Trending'),

                ToggleColumn::make('is_top_choice')
                    ->label('Top Choice'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dibuat'),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Diperbarui'),
            ])
            ->filters([
                SelectFilter::make('genre_id')
                    ->label('Genre')
                    ->options(Genre::all()->pluck('name', 'id'))
                    ->searchable(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->successNotificationTitle('Series berhasil dihapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => ListSeries::route('/'),
            'create' => CreateSeries::route('/create'),
            'edit' => EditSeries::route('/{record}/edit'),
        ];
    }
}