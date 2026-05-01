<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'poster_path',
        'price',
        'is_free',
        'instagram_required',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
