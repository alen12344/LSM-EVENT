<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'registration_id',
        'file_path',
        'uploaded_by',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
