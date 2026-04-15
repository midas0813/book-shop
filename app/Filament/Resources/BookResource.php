<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Models\Book;
use Filament\Forms;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\BulkAction;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('author_id')->preload()->searchable()->relationship('author', 'name'),
                Forms\Components\TextInput::make('title')->required()->unique(Book::class, 'title', ignoreRecord: true),
                Forms\Components\TextInput::make('isbn')->unique(Book::class, 'isbn', ignoreRecord: true)->nullable(),
                Forms\Components\TextInput::make('publication_year')->numeric()->minValue(1)->maxValue(date('Y'))->nullable(),
                Forms\Components\Select::make('genre')
                    ->options(collect(\App\Enums\BookGenreEnum::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name])->toArray())
                    ->preload()
                    ->searchable(),
                Forms\Components\Toggle::make('is_out_of_print')
                    ->label('Out of Print'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('author.name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('isbn')
                    ->searchable(),
                Tables\Columns\TextColumn::make('publication_year')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_out_of_print')
                ->boolean()
                ->label('Out of Print')
                ->trueIcon('heroicon-o-check-circle')
                ->falseIcon('heroicon-o-x-circle')
                ->trueColor('success')
                ->falseColor('danger'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    BulkAction::make('setOutOfPrintStatus')
                    ->label('Set Out of Print Status')
                    ->form([
                        Toggle::make('is_out_of_print')
                            ->label('Is Out of Print')
                            ->default(false),
                    ])
                    ->action(function (Collection $records, array $data) {
                        $records->each->update(['is_out_of_print' => $data['is_out_of_print']]);
                        Notification::make()
                            ->title('Updated!')
                            ->body('The selected records have been updated.')
                            ->success()
                            ->send();
                    })
                    ->color('secondary')
                    ->icon('heroicon-o-adjustments-horizontal'),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBooks::route('/'),
            'create' => Pages\CreateBook::route('/create'),
            'edit' => Pages\EditBook::route('/{record}/edit'),
        ];
    }
}
