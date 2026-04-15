<?php

namespace App\Enums;

enum BookGenreEnum: string
{
    case FICTION = 'Fiction';
    case NON_FICTION = 'Non-Fiction';
    case MYSTERY = 'Mystery';
    case SCIENCE_FICTION = 'Science Fiction';
}
