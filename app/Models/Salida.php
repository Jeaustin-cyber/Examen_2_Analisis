<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Reserva —> Salida solo se navega desde Reserva
class Salida extends Model
{
    protected $table = 'salidas';

    protected $guarded = [];

    protected $casts = ['fecha' => 'datetime'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    // Salida —> Guia (0..1)
    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class);
    }
}