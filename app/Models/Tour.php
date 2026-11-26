<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    protected $guarded = [];

    protected $casts = ['precioPorPersona' => 'float'];

    // Composición: Tour ◆— 0..* Salida
    public function salidas(): HasMany
    {
        return $this->hasMany(Salida::class);
    }
}