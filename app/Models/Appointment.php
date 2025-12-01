<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasFactory;
class Appointment extends Model
{
    use HasFactory;
    public function patient():BelongsTo
    {
        return $this->BelongsTo(Patient::class);
    }
    public function appointments():HasMany
     {
        return $this->hasMany(Appointment::class);
    }
}   
