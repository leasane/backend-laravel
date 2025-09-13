<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Justificatif extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function rendezvous()
    {
        return $this->belongsTo(RendezVous::class);
    }
}
