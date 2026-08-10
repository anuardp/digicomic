<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    protected $table = 'borrow';
    protected $primaryKey = 'borrowID';
    protected $fillable = [
        'borrowID',
        'comicID',
        'visitorID',
        'borrow_date',
        'return_date',
    ];

    public function borrow()
    {
        return $this->belongsTo(Borrow::class, 'comicID');
    }
}
