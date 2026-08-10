<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $table = 'visitor';
    protected $primaryKey = 'visitorID';
    protected $fillable = [
        'visitorID',
        'visitor_username',
        'birthdate',
        'gender',
    ];

    public function borrow()
    {
        return $this->belongsTo(Borrow::class, 'visitorID');
    }
}
