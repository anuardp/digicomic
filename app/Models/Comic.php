<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comic extends Model
{
    protected $table = 'comic';
    protected $primaryKey = 'comicID';
    protected $fillable = [
        'comicID',
        'title',
        'author',
        'genre',
        'publisher',
        'pages',
        'year_released',
        'isbn'
    ];

    public function borrow()
    {
        return $this->belongsTo(Borrow::class, 'comicID');
    }
}
