<?php

namespace App\Models;

use App\Enums\BookGenreEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'author_id',
        'title',
        'isbn',
        'publication_year',
        'genre',
        'is_out_of_print'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'genre' => BookGenreEnum::class
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }
}
