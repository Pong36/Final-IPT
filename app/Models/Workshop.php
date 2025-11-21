<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'date', 'capacity', 'instructor_id'];

    // Tell Eloquent to treat "date" as a Carbon instance
    protected $casts = [
        'date' => 'date',
    ];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}


