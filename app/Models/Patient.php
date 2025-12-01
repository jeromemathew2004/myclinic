<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
     public function patient():BelongsTo
    {
        return $this->BelongsTo(Patient::class);
    }

    public function appointments():HasMany
     {
        return $this->hasMany(Appointment::class);
    }
}
