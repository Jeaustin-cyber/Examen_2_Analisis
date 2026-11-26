<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $guarded = [];

    // Bidireccional: Cliente 1 — 0..* Reserva
    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }
}