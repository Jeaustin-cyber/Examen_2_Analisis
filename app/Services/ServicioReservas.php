<?php

namespace App\Services;

use App\Exceptions\CuposInsuficientesException;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Support\Facades\DB;

class ServicioReservas
{
    public function reservar(int $clienteId, array $items): Reserva
    {
        // Orden fijo por salida para evitar deadlocks entre reservas simultáneas
        usort($items, fn ($a, $b) => $a['salida_id'] <=> $b['salida_id']);

        // Todo o nada: si algo falla se revierte la reserva, los ítems y los cupos
        return DB::transaction(function () use ($clienteId, $items) {
            $reserva = Reserva::create([
                'cliente_id' => $clienteId,
                'fecha' => now(),
                'total' => 0,
            ]);

            $total = 0;

            foreach ($items as $item) {
                $salida = Salida::with('tour')->findOrFail($item['salida_id']);
                $cantidad = (int) $item['cantidad_personas'];

                // Descuento atómico: solo afecta la fila si aún hay cupos.
                // Si dos clientes piden los últimos cupos, uno recibe 0 filas afectadas.
                $filas = Salida::whereKey($salida->id)
                    ->where('cuposDisponibles', '>=', $cantidad)
                    ->decrement('cuposDisponibles', $cantidad);

                if ($filas === 0) {
                    throw new CuposInsuficientesException(
                        "La salida {$salida->id} no tiene cupos suficientes."
                    );
                }

                // Se guarda el precio vigente del tour en este momento
                $precio = $salida->tour->precioPorPersona;

                $reserva->salidas()->attach($salida->id, [
                    'cantidadPersonas' => $cantidad,
                    'precioUnitario' => $precio,
                ]);

                $total += $cantidad * $precio;
            }

            $reserva->update(['total' => $total]);

            return $reserva->load('salidas');
        });
    }
}