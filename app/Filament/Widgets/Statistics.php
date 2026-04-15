<?php

namespace App\Filament\Resources\AuthorResource\Widgets;

use App\Models\Author;
use App\Models\Book;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Statistics extends BaseWidget
{
    protected function getStats(): array
    {
        $authorsCount = Author::count();
        $booksCount = Book::count();
        return [
            Stat::make('Authors', $authorsCount)
                ->description('Total number of authors')
                ->icon('heroicon-o-users'),
            Stat::make('Books', $booksCount)
                ->description('Total number of books')
                ->icon('heroicon-o-book-open')
        ];
    }
}
