<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disponibilte extends Model
{
use HasFactory;
protected $guarded = [];
    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }

    public function rendezvous()
    {
        return $this->hasMany(RendezVous::class);
    }
}
