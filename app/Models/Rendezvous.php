<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rendezvous extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }

    public function disponibilite()
    {
        return $this->belongsTo(Disponibilte::class);
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }

    public function justificatif()
    {
        return $this->hasOne(Justificatif::class);
    }
}
