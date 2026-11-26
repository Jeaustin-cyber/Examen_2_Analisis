<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

// Clase asociación entre Reserva y Salida
class ItemReserva extends Pivot
{
    protected $table = 'item_reservas';

    public $incrementing = true;

    protected $guarded = [];

    protected $casts = [
        'cantidadPersonas' => 'integer',
        'precioUnitario' => 'float',
    ];

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    public function salida(): BelongsTo
    {
        return $this->belongsTo(Salida::class);
    }
}