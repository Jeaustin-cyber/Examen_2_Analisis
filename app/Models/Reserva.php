<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    protected $guarded = [];

    protected $casts = ['fecha' => 'datetime', 'total' => 'float'];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Reserva —> 1..* Salida, con la clase asociación ItemReserva
    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'item_reservas')
            ->using(ItemReserva::class)
            ->withPivot('cantidadPersonas', 'precioUnitario')
            ->withTimestamps();
    }

    public function items(): HasMany
    {
        return $this->hasMany(ItemReserva::class);
    }
}