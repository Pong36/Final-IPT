<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = ['attendee_name', 'attendee_email', 'status', 'notes', 'workshop_id'];

    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }
}
